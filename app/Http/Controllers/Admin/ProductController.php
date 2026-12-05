<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Supplier;
use App\Support\StorefrontCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $search = trim($request->string('q')->toString());
        $products = Product::query()
            ->with(['supplier', 'category', 'subcategory'])
            ->withSum('variants', 'stock')
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('admin.products.rows', ['products' => $products])->render(),
                'next' => $products->nextPageUrl(),
            ]);
        }

        return view('admin.products.index', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true]),
            'suppliers' => Supplier::query()->orderBy('shop_name')->get(),
            'categories' => Category::query()->with('subcategories')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = DB::transaction(function () use ($request): Product {
            $product = Product::query()->create($this->productData($request));
            $this->syncVariants($product, $request);
            $this->syncImages($product, $request);

            return $product;
        });

        StorefrontCache::bump();

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product saved.');
    }

    public function show(Product $product): View
    {
        $product->load([
            'supplier',
            'category',
            'subcategory',
            'variants',
            'images',
            'reviews.user',
        ]);

        return view('admin.products.show', [
            'product' => $product,
            'stock' => (int) $product->variants->sum('stock'),
        ]);
    }

    public function edit(Product $product): View
    {
        $product->load(['variants', 'images']);

        return view('admin.products.form', [
            'product' => $product,
            'suppliers' => Supplier::query()->orderBy('shop_name')->get(),
            'categories' => Category::query()->with('subcategories')->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        DB::transaction(function () use ($request, $product): void {
            $product->update($this->productData($request, $product));
            $this->syncVariants($product, $request);
            $this->syncImages($product, $request);
        });

        StorefrontCache::bump();

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        StorefrontCache::bump();

        return redirect()->route('admin.products.index')->with('status', 'Product removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function productData(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'subcategory_id' => [
                'nullable',
                Rule::exists('subcategories', 'id')
                    ->where('category_id', $request->integer('category_id'))
                    ->whereNull('deleted_at'),
            ],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'integer', 'min:0'],
            'compare_price' => ['nullable', 'integer', 'min:0'],
            'image_urls' => ['nullable', 'string', 'max:10000'],
            'image_files' => ['nullable', 'array'],
            'image_files.*' => ['image', 'max:4096'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.size' => ['required', 'string', 'max:40'],
            'variants.*.color' => ['required', 'string', 'max:40'],
            'variants.*.sku' => ['nullable', 'string', 'max:80'],
            'variants.*.price' => ['nullable', 'integer', 'min:0'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
        ]);

        $slug = Str::slug($data['name']);
        $base = $slug;
        $suffix = 2;
        while (Product::query()->where('slug', $slug)->when($product, fn ($query) => $query->whereKeyNot($product->id))->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return [
            'supplier_id' => $data['supplier_id'],
            'category_id' => $data['category_id'],
            'subcategory_id' => $data['subcategory_id'] ?: null,
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'],
            'price' => $data['price'],
            'compare_price' => $data['compare_price'] ?: null,
            'is_new' => $request->boolean('is_new'),
            'is_bestseller' => $request->boolean('is_bestseller'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function syncVariants(Product $product, Request $request): void
    {
        $rows = $request->input('variants', []);
        $seen = [];
        $kept = [];

        foreach ($rows as $index => $row) {
            $key = Str::lower($row['size']).'|'.Str::lower($row['color']);
            if (isset($seen[$key])) {
                throw ValidationException::withMessages([
                    "variants.$index.size" => 'Each size and color pair must be unique.',
                ]);
            }
            $seen[$key] = true;

            $sku = trim((string) ($row['sku'] ?? ''));
            if ($sku === '') {
                $sku = sprintf(
                    'RC-%03d-%s-%s',
                    $product->id,
                    Str::upper(Str::slug($row['size'], '')),
                    Str::upper(Str::slug($row['color'], '')),
                );
            }

            $variant = null;
            if (! empty($row['id'])) {
                $variant = $product->variants()->whereKey($row['id'])->first();
            }

            if (ProductVariant::query()->where('sku', $sku)->when($variant, fn ($query) => $query->whereKeyNot($variant->id))->exists()) {
                throw ValidationException::withMessages([
                    "variants.$index.sku" => 'This SKU is already used.',
                ]);
            }

            $payload = [
                'size' => $row['size'],
                'color' => $row['color'],
                'sku' => $sku,
                'price' => $row['price'] !== '' && $row['price'] !== null ? (int) $row['price'] : null,
                'stock' => (int) $row['stock'],
                'is_active' => filter_var($row['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ];

            if ($variant) {
                $variant->update($payload);
            } else {
                $variant = $product->variants()->create($payload);
            }

            $kept[] = $variant->id;
        }

        $product->variants()->whereNotIn('id', $kept)->delete();
    }

    private function syncImages(Product $product, Request $request): void
    {
        $urls = collect($request->input('existing_images', []))
            ->filter(fn ($url): bool => is_string($url) && trim($url) !== '')
            ->map(fn (string $url): string => trim($url))
            ->values();

        foreach ($request->file('image_files', []) as $file) {
            $path = $file->store('products', 'r2');
            $urls->push(Storage::disk('r2')->url($path));
        }

        if ($urls->isEmpty()) {
            throw ValidationException::withMessages([
                'image_files' => 'Please upload at least one product image.',
            ]);
        }

        $product->images()->delete();

        foreach ($urls as $index => $url) {
            $product->images()->create([
                'url' => $url,
                'sort_order' => $index,
            ]);
        }
    }
}

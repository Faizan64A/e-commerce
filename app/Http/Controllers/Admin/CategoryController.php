<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\StorefrontCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::query()
                ->withCount(['products', 'subcategories'])
                ->orderByDesc('show_on_home')
                ->orderBy('home_sort_order')
                ->orderBy('sort_order')
                ->paginate(12),
            'homeSlotsUsed' => Category::query()->where('show_on_home', true)->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category(['is_active' => true, 'sort_order' => 0, 'show_on_home' => false, 'home_sort_order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Category::query()->create($this->validated($request));
        StorefrontCache::bump();

        return redirect()->route('admin.categories.index')->with('status', 'Category saved.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', ['category' => $category]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));
        StorefrontCache::bump();

        return redirect()->route('admin.categories.index')->with('status', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();
        StorefrontCache::bump();

        return redirect()->route('admin.categories.index')->with('status', 'Category and related catalog items removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Category $category = null): array
    {
        $showOnHome = $request->boolean('show_on_home');
        $homeSlotsUsed = Category::query()
            ->where('show_on_home', true)
            ->when($category, fn ($query) => $query->whereKeyNot($category->id))
            ->count();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('categories', 'slug')->whereNull('deleted_at')->ignore($category?->id)],
            'tagline' => ['nullable', 'string', 'max:120'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'home_sort_order' => ['nullable', 'integer', 'min:0', 'max:99'],
            'show_on_home' => [
                Rule::excludeIf(! $showOnHome),
                function (string $attribute, mixed $value, \Closure $fail) use ($homeSlotsUsed): void {
                    if ($homeSlotsUsed >= Category::HOME_LIMIT) {
                        $fail('Homepage Shop by Category can show at most '.Category::HOME_LIMIT.' categories.');
                    }
                },
            ],
        ]);

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('categories', 'r2');
            $data['image'] = Storage::disk('r2')->url($path);
        } elseif ($category) {
            $data['image'] = $category->image;
        }

        unset($data['image_file']);

        $data['slug'] = $data['slug'] !== null && $data['slug'] !== ''
            ? Str::slug($data['slug'])
            : Str::slug($data['name']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['home_sort_order'] = (int) ($data['home_sort_order'] ?? 0);
        $data['tagline'] = isset($data['tagline']) ? trim((string) $data['tagline']) : null;
        $data['tagline'] = $data['tagline'] === '' ? null : $data['tagline'];
        $data['is_active'] = $request->boolean('is_active');
        $data['show_on_home'] = $showOnHome;

        return $data;
    }
}

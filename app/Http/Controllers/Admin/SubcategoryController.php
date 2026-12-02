<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use App\Support\StorefrontCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubcategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.subcategories.index', [
            'subcategories' => Subcategory::query()->with('category')->withCount('products')->orderBy('category_id')->orderBy('sort_order')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.subcategories.form', [
            'subcategory' => new Subcategory(['is_active' => true, 'sort_order' => 0]),
            'categories' => Category::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Subcategory::query()->create($this->validated($request));
        StorefrontCache::bump();

        return redirect()->route('admin.subcategories.index')->with('status', 'Subcategory saved.');
    }

    public function edit(Subcategory $subcategory): View
    {
        return view('admin.subcategories.form', [
            'subcategory' => $subcategory,
            'categories' => Category::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Subcategory $subcategory): RedirectResponse
    {
        $subcategory->update($this->validated($request, $subcategory));
        StorefrontCache::bump();

        return redirect()->route('admin.subcategories.index')->with('status', 'Subcategory updated.');
    }

    public function destroy(Subcategory $subcategory): RedirectResponse
    {
        if ($subcategory->products()->exists()) {
            return back()->withErrors(['subcategory' => 'This subcategory still has products.']);
        }

        $subcategory->delete();
        StorefrontCache::bump();

        return back()->with('status', 'Subcategory removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Subcategory $subcategory = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('subcategories', 'slug')->ignore($subcategory?->id)],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('subcategories', 'r2');
            $data['image'] = Storage::disk('r2')->url($path);
        } elseif ($subcategory) {
            $data['image'] = $subcategory->image;
        }

        unset($data['image_file']);

        $data['slug'] = $data['slug'] !== null && $data['slug'] !== ''
            ? Str::slug($data['slug'])
            : Str::slug($data['name']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}

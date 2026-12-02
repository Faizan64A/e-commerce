<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Support\StorefrontCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        return view('admin.banners.index', [
            'banners' => Banner::query()->with('category')->orderBy('sort_order')->orderByDesc('id')->paginate(12),
            'placements' => Banner::placements(),
        ]);
    }

    public function create(): View
    {
        return view('admin.banners.form', [
            'banner' => new Banner([
                'is_active' => true,
                'sort_order' => 0,
                'placement' => Banner::PLACEMENT_AFTER_CATEGORY,
            ]),
            'categories' => Category::query()->orderBy('sort_order')->get(),
            'placements' => Banner::placements(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Banner::query()->create($this->validated($request));
        StorefrontCache::bump();

        return redirect()->route('admin.banners.index')->with('status', 'Promotional banner saved.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', [
            'banner' => $banner,
            'categories' => Category::query()->orderBy('sort_order')->get(),
            'placements' => Banner::placements(),
        ]);
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $banner->update($this->validated($request, $banner));
        StorefrontCache::bump();

        return redirect()->route('admin.banners.index')->with('status', 'Promotional banner updated.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();
        StorefrontCache::bump();

        return redirect()->route('admin.banners.index')->with('status', 'Promotional banner removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Banner $banner = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'image_url' => ['nullable', 'string', 'max:2048'],
            'button_text' => ['nullable', 'string', 'max:80'],
            'button_link' => ['nullable', 'string', 'max:2048'],
            'placement' => ['required', 'string', Rule::in(array_keys(Banner::placements()))],
            'category_id' => [
                Rule::requiredIf($request->input('placement') === Banner::PLACEMENT_AFTER_CATEGORY),
                'nullable',
                'integer',
                'exists:categories,id',
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image_file')) {
            $useR2 = filled(config('filesystems.disks.r2.key'))
                && filled(config('filesystems.disks.r2.bucket'))
                && filled(config('filesystems.disks.r2.endpoint'));

            $disk = $useR2 ? 'r2' : 'public';
            $path = $request->file('image_file')->store('banners', $disk);
            $data['image'] = Storage::disk($disk)->url($path);
        } elseif (! empty($data['image_url'])) {
            $data['image'] = trim($data['image_url']);
        } elseif ($banner) {
            $data['image'] = $banner->image;
        }

        unset($data['image_file'], $data['image_url']);

        if ($data['placement'] !== Banner::PLACEMENT_AFTER_CATEGORY) {
            $data['category_id'] = null;
        }

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}

@extends('layouts.admin')

@section('title', $banner->exists ? 'Edit banner' : 'New banner')
@section('heading', $banner->exists ? 'Edit banner' : 'New banner')

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" class="max-w-2xl space-y-4 rounded-3xl border border-stone-200/80 bg-white p-6">
    @csrf
    @if ($banner->exists) @method('PUT') @endif

    <label class="block text-sm">Title
        <input name="title" value="{{ old('title', $banner->title) }}" required placeholder="e.g. Festive Lawn Collection — Flat 25% Off" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
    </label>

    <div class="grid gap-4 sm:grid-cols-2">
        <label class="block text-sm">Badge / Eyebrow (optional)
            <input name="badge" value="{{ old('badge', $banner->badge) }}" placeholder="e.g. Limited Time Offer" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
        <label class="block text-sm">Sort order
            <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}" min="0" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
    </div>

    <label class="block text-sm">Description (optional)
        <textarea name="description" rows="2" placeholder="Short promotional copy shown on the banner..." class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">{{ old('description', $banner->description) }}</textarea>
    </label>

    <div class="grid gap-4 sm:grid-cols-2">
        <label class="block text-sm">Placement
            <select name="placement" id="banner-placement" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
                @foreach ($placements as $value => $label)
                    <option value="{{ $value }}" @selected(old('placement', $banner->placement) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>

        <label class="block text-sm" id="banner-category-wrap">Show after category
            <select name="category_id" id="banner-category-id" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
                <option value="">Select category...</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $banner->category_id) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <label class="block text-sm">Button text (optional)
            <input name="button_text" value="{{ old('button_text', $banner->button_text) }}" placeholder="e.g. Shop Collection" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
        <label class="block text-sm">Button link (optional)
            <input name="button_link" value="{{ old('button_link', $banner->button_link) }}" placeholder="e.g. /category/women" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
    </div>

    <div class="space-y-3">
        <span class="block text-sm font-medium text-stone-700">Banner Image (optional)</span>
        <label class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-stone-700 bg-[#141413] px-6 py-8 text-center transition hover:border-[#B08D57] hover:bg-[#1C1B18]">
            <svg class="h-8 w-8 text-[#B08D57]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
            <span class="mt-2 text-sm font-semibold text-stone-100">Click to upload banner image</span>
            <span class="mt-1 text-xs text-stone-400">Wide landscape recommended (PNG, JPG or WEBP up to 5MB)</span>
            <input type="file" name="image_file" id="banner-image-input" accept="image/*" class="sr-only">
        </label>
        <label class="block text-sm">Or paste image URL
            <input name="image_url" value="{{ old('image_url') }}" placeholder="https://..." class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
        <div id="banner-image-preview" class="{{ $banner->image ? '' : 'hidden' }} flex items-center gap-4 rounded-2xl border border-stone-700 bg-[#141413] p-3">
            <img id="banner-preview-img" src="{{ $banner->image }}" alt="Banner preview" class="h-20 w-36 rounded-xl border border-stone-700 object-cover">
            <div class="text-xs text-stone-300">
                <p class="font-semibold text-stone-100" id="banner-preview-name">{{ $banner->image ? 'Current Banner Image' : '' }}</p>
                <p class="mt-0.5 text-stone-400">Shown behind / beside promotional text</p>
            </div>
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm font-semibold">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(filter_var(old('is_active', $banner->is_active), FILTER_VALIDATE_BOOLEAN))> Active
    </label>

    <div class="flex items-center justify-between pt-2">
        <button type="submit" class="rounded-full bg-[#141413] px-6 py-3 text-xs font-semibold tracking-wider text-white uppercase">Save banner</button>
        @if ($banner->exists)
            <button type="submit" form="delete-banner" class="text-sm font-semibold text-rose-600" onclick="return confirm('Delete this banner?')">Delete</button>
        @endif
    </div>
</form>

@if ($banner->exists)
    <form id="delete-banner" method="POST" action="{{ route('admin.banners.destroy', $banner) }}" class="hidden">@csrf @method('DELETE')</form>
@endif

<script>
    (function () {
        const placement = document.getElementById('banner-placement');
        const categoryWrap = document.getElementById('banner-category-wrap');
        const categorySelect = document.getElementById('banner-category-id');

        function syncPlacement() {
            const isAfterCategory = placement?.value === 'after_category';
            if (categoryWrap) categoryWrap.style.opacity = isAfterCategory ? '1' : '0.45';
            if (categorySelect) categorySelect.disabled = !isAfterCategory;
        }

        placement?.addEventListener('change', syncPlacement);
        syncPlacement();

        document.getElementById('banner-image-input')?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const preview = document.getElementById('banner-image-preview');
            const img = document.getElementById('banner-preview-img');
            const name = document.getElementById('banner-preview-name');
            img.src = URL.createObjectURL(file);
            name.textContent = file.name;
            preview.classList.remove('hidden');
        });
    })();
</script>
@endsection

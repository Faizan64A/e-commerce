@extends('layouts.admin')

@section('title', $subcategory->exists ? 'Edit subcategory' : 'New subcategory')
@section('heading', $subcategory->exists ? 'Edit subcategory' : 'New subcategory')

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $subcategory->exists ? route('admin.subcategories.update', $subcategory) : route('admin.subcategories.store') }}" class="max-w-2xl space-y-4 rounded-3xl border border-stone-200/80 bg-white p-6">
    @csrf
    @if ($subcategory->exists) @method('PUT') @endif
    <label class="block text-sm">Category
        <select name="category_id" required class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $subcategory->category_id) === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm">Name
        <input name="name" value="{{ old('name', $subcategory->name) }}" required class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
    </label>
    <label class="block text-sm">Slug
        <input name="slug" value="{{ old('slug', $subcategory->slug) }}" placeholder="Generated from the name if empty" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
    </label>
    <div class="space-y-3">
        <span class="block text-sm font-medium text-stone-700">Subcategory Image</span>
        <label class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-stone-700 bg-[#141413] px-6 py-8 text-center transition hover:border-[#B08D57] hover:bg-[#1C1B18]">
            <svg class="h-8 w-8 text-[#B08D57]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
            <span class="mt-2 text-sm font-semibold text-stone-100">Click to upload subcategory image</span>
            <span class="mt-1 text-xs text-stone-400">PNG, JPG or WEBP up to 5MB</span>
            <input type="file" name="image_file" id="subcategory-image-input" accept="image/*" class="sr-only">
        </label>
        <div id="subcategory-image-preview" class="{{ $subcategory->image ? '' : 'hidden' }} flex items-center gap-4 rounded-2xl border border-stone-700 bg-[#141413] p-3">
            <img id="subcategory-preview-img" src="{{ $subcategory->image }}" alt="Subcategory preview" class="h-20 w-20 rounded-full border border-stone-700 object-cover">
            <div class="text-xs text-stone-300">
                <p class="font-semibold text-stone-100" id="subcategory-preview-name">{{ $subcategory->image ? 'Current Subcategory Image' : '' }}</p>
                <p class="mt-0.5 text-stone-400">Stored on Cloudflare R2</p>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('subcategory-image-input')?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const preview = document.getElementById('subcategory-image-preview');
            const img = document.getElementById('subcategory-preview-img');
            const name = document.getElementById('subcategory-preview-name');
            img.src = URL.createObjectURL(file);
            name.textContent = file.name;
            preview.classList.remove('hidden');
        });
    </script>
    <label class="block text-sm">Sort order
        <input type="number" name="sort_order" value="{{ old('sort_order', $subcategory->sort_order) }}" min="0" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
    </label>
    <label class="flex items-center gap-2 text-sm font-semibold">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(filter_var(old('is_active', $subcategory->is_active), FILTER_VALIDATE_BOOLEAN))> Active
    </label>
    <div class="flex items-center justify-between">
        <button type="submit" class="rounded-full bg-[#141413] px-6 py-3 text-xs font-semibold tracking-wider text-white uppercase">Save subcategory</button>
        @if ($subcategory->exists)
            <button type="submit" form="delete-subcategory" class="text-sm font-semibold text-rose-600" onclick="return confirm('Delete this subcategory and all of its products?')">Delete</button>
        @endif
    </div>
</form>
@if ($subcategory->exists)
    <form id="delete-subcategory" method="POST" action="{{ route('admin.subcategories.destroy', $subcategory) }}" class="hidden">@csrf @method('DELETE')</form>
@endif
@endsection
@extends('layouts.admin')

@section('title', $product->exists ? 'Edit product' : 'New product')
@section('heading', $product->exists ? 'Edit product' : 'New product')

@php
    $variantRows = old('variants');
    if (! is_array($variantRows)) {
        $variantRows = $product->exists
            ? $product->variants->map(fn ($variant) => [
                'id' => $variant->id,
                'size' => $variant->size,
                'color' => $variant->color,
                'sku' => $variant->sku,
                'price' => $variant->price,
                'stock' => $variant->stock,
                'is_active' => $variant->is_active ? '1' : '0',
            ])->all()
            : [['size' => 'S', 'color' => 'Ivory', 'sku' => '', 'price' => '', 'stock' => 5, 'is_active' => '1']];
    }
    $imageUrls = old('image_urls', $product->exists ? $product->images->pluck('url')->implode("\n") : '');
@endphp

@section('content')
@if ($product->exists)
    <div class="mb-5 flex justify-end">
        <a href="{{ route('admin.products.show', $product) }}" class="rounded-full border border-stone-300 bg-white px-4 py-2 text-xs font-semibold tracking-wider text-[#141413] uppercase">View product</a>
    </div>
@endif
<form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="space-y-6">
    @csrf
    @if ($product->exists) @method('PUT') @endif

    <section class="grid gap-4 rounded-3xl border border-stone-200/80 bg-white p-6 lg:grid-cols-2">
        <label class="block text-sm lg:col-span-2">Name
            <input name="name" value="{{ old('name', $product->name) }}" required class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
        <label class="block text-sm">Supplier
            <select name="supplier_id" required class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected((int) old('supplier_id', $product->supplier_id) === $supplier->id)>{{ $supplier->shop_name }}</option>
                @endforeach
            </select>
        </label>
        <label class="block text-sm">Category
            <select name="category_id" id="category-select" required class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="block text-sm">Subcategory
            <select name="subcategory_id" id="subcategory-select" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
                <option value="">None</option>
                @foreach ($categories as $category)
                    @foreach ($category->subcategories as $subcategory)
                        <option value="{{ $subcategory->id }}" data-category="{{ $category->id }}" @selected((int) old('subcategory_id', $product->subcategory_id) === $subcategory->id)>{{ $subcategory->name }}</option>
                    @endforeach
                @endforeach
            </select>
        </label>
        <div class="grid grid-cols-2 gap-4">
            <label class="block text-sm">Price
                <input type="number" name="price" min="0" value="{{ old('price', $product->price) }}" required class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
            </label>
            <label class="block text-sm">Compare price
                <input type="number" name="compare_price" min="0" value="{{ old('compare_price', $product->compare_price) }}" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
            </label>
        </div>
        <label class="block text-sm lg:col-span-2">Description
            <textarea name="description" rows="5" required class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">{{ old('description', $product->description) }}</textarea>
        </label>
        <div class="flex flex-wrap gap-4 text-sm font-semibold lg:col-span-2">
            @foreach (['is_active' => 'Active', 'is_new' => 'New arrival', 'is_bestseller' => 'Bestseller'] as $field => $label)
                <label class="flex items-center gap-2">
                    <input type="hidden" name="{{ $field }}" value="0">
                    <input type="checkbox" name="{{ $field }}" value="1" @checked(filter_var(old($field, $product->{$field} ?? ($field === 'is_active')), FILTER_VALIDATE_BOOLEAN))>
                    {{ $label }}
                </label>
            @endforeach
        </div>
    </section>

    <section class="rounded-3xl border border-stone-200/80 bg-white p-6">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-display text-xl font-semibold">Variants</h2>
            <button type="button" id="add-variant" class="rounded-full border border-stone-300 px-4 py-2 text-xs font-semibold tracking-wider uppercase">Add variant</button>
        </div>
        <div id="variant-rows" class="space-y-3">
            @foreach ($variantRows as $index => $row)
                @include('admin.products.variant-row', ['index' => $index, 'row' => $row])
            @endforeach
        </div>
    </section>

    <section class="space-y-4 rounded-3xl border border-stone-200/80 bg-white p-6">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-xl font-semibold">Product Images</h2>
            <span class="text-xs font-medium text-stone-400">Stored on Cloudflare R2</span>
        </div>

        <label class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-stone-700 bg-[#141413] px-6 py-8 text-center transition hover:border-[#B08D57] hover:bg-[#1C1B18]">
            <svg class="h-8 w-8 text-[#B08D57]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
            <span class="mt-2 text-sm font-semibold text-stone-100">Click to upload product photos</span>
            <span class="mt-1 text-xs text-stone-400">Select one or multiple images (PNG, JPG, WEBP)</span>
            <input type="file" name="image_files[]" id="product-images-input" accept="image/*" multiple class="sr-only">
        </label>

        <div id="product-new-previews" class="hidden space-y-2">
            <p class="text-xs font-semibold tracking-wider text-stone-400 uppercase">New Uploads Preview</p>
            <div id="product-new-grid" class="grid grid-cols-2 gap-3 sm:grid-cols-4 md:grid-cols-5"></div>
        </div>

        @if ($product->exists && $product->images->isNotEmpty())
            <div class="space-y-2">
                <p class="text-xs font-semibold tracking-wider text-stone-400 uppercase">Saved Images</p>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 md:grid-cols-5" id="product-saved-grid">
                    @foreach ($product->images as $image)
                        <div class="group relative overflow-hidden rounded-2xl border border-stone-700 bg-[#141413]" data-saved-image>
                            <input type="hidden" name="existing_images[]" value="{{ $image->url }}">
                            <img src="{{ $image->url }}" alt="" class="h-28 w-full object-cover">
                            <button type="button" onclick="this.closest('[data-saved-image]').remove()" class="absolute top-1.5 right-1.5 flex h-6 w-6 items-center justify-center rounded-full bg-black/70 text-xs font-bold text-white opacity-90 transition hover:bg-rose-600" title="Remove image">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    <script>
        document.getElementById('product-images-input')?.addEventListener('change', (e) => {
            const files = Array.from(e.target.files || []);
            const wrapper = document.getElementById('product-new-previews');
            const grid = document.getElementById('product-new-grid');
            grid.innerHTML = '';
            if (!files.length) {
                wrapper.classList.add('hidden');
                return;
            }
            files.forEach((file) => {
                const card = document.createElement('div');
                card.className = 'overflow-hidden rounded-2xl border border-[#B08D57]/50 bg-[#141413]';
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.className = 'h-28 w-full object-cover';
                const caption = document.createElement('div');
                caption.className = 'truncate px-2 py-1.5 text-[11px] font-medium text-stone-300';
                caption.textContent = file.name;
                card.append(img, caption);
                grid.appendChild(card);
            });
            wrapper.classList.remove('hidden');
        });
    </script>

    <div class="flex items-center justify-between">
        <button type="submit" class="rounded-full bg-[#B08D57] px-6 py-3 text-xs font-bold tracking-wider text-[#141413] uppercase">Save product</button>
        @if ($product->exists)
            <button type="submit" form="delete-product" class="text-sm font-semibold text-rose-600" onclick="return confirm('Delete this product?')">Delete</button>
        @endif
    </div>
</form>
@if ($product->exists)
    <form id="delete-product" method="POST" action="{{ route('admin.products.destroy', $product) }}" class="hidden">@csrf @method('DELETE')</form>
@endif

<template id="variant-template">
    @include('admin.products.variant-row', ['index' => '__INDEX__', 'row' => ['size' => '', 'color' => '', 'sku' => '', 'price' => '', 'stock' => 0, 'is_active' => '1']])
</template>

<script>
    const categorySelect = document.getElementById('category-select');
    const subcategorySelect = document.getElementById('subcategory-select');
    function filterSubcategories() {
        const categoryId = categorySelect.value;
        [...subcategorySelect.options].forEach((option) => {
            if (! option.dataset.category) return;
            const visible = option.dataset.category === categoryId;
            option.hidden = ! visible;
            if (! visible && option.selected) subcategorySelect.value = '';
        });
    }
    categorySelect.addEventListener('change', filterSubcategories);
    filterSubcategories();

    document.getElementById('add-variant').addEventListener('click', () => {
        const rows = document.getElementById('variant-rows');
        const html = document.getElementById('variant-template').innerHTML.replaceAll('__INDEX__', String(rows.children.length));
        rows.insertAdjacentHTML('beforeend', html);
    });
</script>
@endsection

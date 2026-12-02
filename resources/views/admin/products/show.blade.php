@extends('layouts.admin')

@section('title', $product->name)
@section('heading', $product->name)

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-end gap-3">
    <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="inline-flex items-center rounded-full border border-stone-300 bg-white px-4 py-2 text-xs font-semibold tracking-wider text-[#141413] uppercase">Store page</a>
    <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center rounded-full bg-[#141413] px-4 py-2 text-xs font-semibold tracking-wider text-white uppercase">Edit product</a>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    <section class="rounded-3xl border border-stone-200/80 bg-white p-6 lg:col-span-2">
        @if ($product->images->isNotEmpty())
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ($product->images as $image)
                    <img src="{{ $image->url }}" alt="{{ $product->name }}" class="aspect-[4/5] w-full rounded-2xl object-cover">
                @endforeach
            </div>
        @else
            <p class="text-sm text-stone-500">No images uploaded.</p>
        @endif

        <h2 class="mt-6 font-display text-xl font-semibold">Description</h2>
        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-stone-600">{{ $product->description }}</p>
    </section>

    <section class="space-y-4 rounded-3xl border border-stone-200/80 bg-white p-6 text-sm">
        <div class="flex flex-wrap gap-2">
            <span class="rounded-full px-3 py-1 text-[11px] font-semibold tracking-wider uppercase {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500' }}">{{ $product->is_active ? 'Active' : 'Hidden' }}</span>
            @if ($product->is_new)
                <span class="rounded-full bg-amber-50 px-3 py-1 text-[11px] font-semibold tracking-wider text-amber-700 uppercase">New</span>
            @endif
            @if ($product->is_bestseller)
                <span class="rounded-full bg-stone-100 px-3 py-1 text-[11px] font-semibold tracking-wider text-stone-600 uppercase">Bestseller</span>
            @endif
        </div>
        <p class="text-2xl font-semibold">₨{{ number_format($product->price) }}</p>
        @if ($product->compare_price)
            <p class="text-stone-400 line-through">₨{{ number_format($product->compare_price) }}</p>
        @endif
        <dl class="space-y-3 border-t border-stone-100 pt-4">
            <div>
                <dt class="text-[11px] tracking-wider text-stone-400 uppercase">Supplier</dt>
                <dd class="mt-1 font-semibold">
                    @if ($product->supplier)
                        <a href="{{ route('admin.suppliers.show', $product->supplier) }}" class="text-[#B08D57]">{{ $product->supplier->shop_name }}</a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-[11px] tracking-wider text-stone-400 uppercase">Category</dt>
                <dd class="mt-1">{{ $product->category?->name ?? '—' }}@if ($product->subcategory) <span class="text-stone-500">/ {{ $product->subcategory->name }}</span>@endif</dd>
            </div>
            <div>
                <dt class="text-[11px] tracking-wider text-stone-400 uppercase">Stock</dt>
                <dd class="mt-1 font-semibold">{{ $stock }}</dd>
            </div>
            <div>
                <dt class="text-[11px] tracking-wider text-stone-400 uppercase">Slug</dt>
                <dd class="mt-1 text-stone-600">{{ $product->slug }}</dd>
            </div>
        </dl>
    </section>
</div>

<section class="mt-6 overflow-hidden rounded-3xl border border-stone-200/80 bg-white">
    <div class="border-b border-stone-100 px-6 py-4">
        <h2 class="font-display text-xl font-semibold">Variants</h2>
    </div>
    <table class="min-w-full text-left text-sm">
        <thead class="bg-[#FAF9F6] text-[11px] tracking-wider text-stone-500 uppercase">
            <tr>
                <th class="px-5 py-3 font-semibold">Size</th>
                <th class="px-5 py-3 font-semibold">Color</th>
                <th class="px-5 py-3 font-semibold">SKU</th>
                <th class="px-5 py-3 font-semibold">Price</th>
                <th class="px-5 py-3 font-semibold">Stock</th>
                <th class="px-5 py-3 font-semibold">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse ($product->variants as $variant)
                <tr>
                    <td class="px-5 py-4">{{ $variant->size }}</td>
                    <td class="px-5 py-4">{{ $variant->color }}</td>
                    <td class="px-5 py-4 text-stone-600">{{ $variant->sku }}</td>
                    <td class="px-5 py-4">{{ $variant->price !== null ? '₨'.number_format($variant->price) : '—' }}</td>
                    <td class="px-5 py-4">{{ $variant->stock }}</td>
                    <td class="px-5 py-4">{{ $variant->is_active ? 'Active' : 'Hidden' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-5 py-6 text-stone-500">No variants yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>

<section class="mt-6 rounded-3xl border border-stone-200/80 bg-white p-6">
    <h2 class="font-display text-xl font-semibold">Reviews</h2>
    @forelse ($product->reviews as $review)
        <div class="border-b border-stone-100 py-4 text-sm last:border-0">
            <p class="font-semibold">{{ $review->user?->name ?? 'Customer' }} <span class="font-normal text-stone-400">· {{ $review->rating }}/5</span></p>
            <p class="mt-1 text-stone-600">{{ $review->comment }}</p>
        </div>
    @empty
        <p class="mt-3 text-sm text-stone-500">No reviews yet.</p>
    @endforelse
</section>
@endsection

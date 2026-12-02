@extends('layouts.store')

@section('title', 'My Favorites — Revecart')

@section('content')
<div class="min-h-[70vh] bg-[#FAF9F6]">
    <div class="site-container py-10 sm:py-14">
        <div class="mb-8 rounded-3xl border border-stone-200/80 bg-white p-6 sm:p-8">
            <p class="mb-1.5 text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Saved Pieces</p>
            <h1 class="font-display text-3xl font-semibold text-[#141413] sm:text-4xl">My Wishlist</h1>
            <p class="mt-1 text-sm text-stone-500"><span id="fav-count-label">{{ count($products) }} {{ count($products) === 1 ? 'item' : 'items' }}</span> in your wishlist</p>
        </div>
        <div id="favorites-skeleton" class="hidden grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6">
            @for ($i = 0; $i < 4; $i++)
                <div class="overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200/70">
                    <div class="skeleton aspect-[3/4]"></div>
                    <div class="space-y-3 p-4">
                        <div class="skeleton h-4 w-3/4 rounded-full"></div>
                        <div class="skeleton h-4 w-1/3 rounded-full"></div>
                    </div>
                </div>
            @endfor
        </div>
        <div id="favorites-empty" class="{{ count($products) ? 'hidden' : '' }} rounded-3xl border border-stone-200/80 bg-white p-10 text-center sm:p-16">
            <h2 class="mb-2 font-display text-2xl font-semibold text-[#141413]">No favorites yet</h2>
            <p class="mb-6 text-sm text-stone-500">Tap the heart on any piece to curate your personal wishlist.</p>
            <a href="{{ route('products.index') }}" class="inline-block rounded-full bg-[#141413] px-7 py-3 text-xs font-semibold tracking-[0.14em] text-[#FAF9F6] uppercase transition hover:bg-[#2A2927]">
                Explore Collection
            </a>
        </div>
        <div id="favorites-grid" class="{{ count($products) ? 'grid' : 'hidden' }} grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6">
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</div>
@endsection

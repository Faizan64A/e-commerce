@extends('layouts.store')

@section('title', 'Search — RUHZA')

@section('content')
<div class="min-h-[75vh] bg-[#FAF9F6] font-catalog">
    <div class="site-container py-10 sm:py-14">
        <div class="mb-10 rounded-3xl border border-stone-200/80 bg-white p-6 sm:p-8">
            <p class="mb-1.5 text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Catalog Search</p>
            <h1 class="font-display text-3xl font-semibold text-[#141413] sm:text-4xl">Search Results</h1>

            <form action="{{ route('products.search') }}" method="get" class="relative mt-5 max-w-xl">
                <svg class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3-3"/></svg>
                <input
                    type="search"
                    name="q"
                    value="{{ $query }}"
                    placeholder="Search for products..."
                    class="w-full rounded-full py-3 pr-5 pl-11 text-sm"
                >
            </form>

            <p class="mt-4 text-xs font-semibold tracking-wider text-stone-500 uppercase">
                {{ $productPage->total() }} result{{ $productPage->total() === 1 ? '' : 's' }}{{ $query !== '' ? ' for "'.$query.'"' : '' }}
            </p>
        </div>

        <div data-product-grid class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6">
            @forelse ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <div class="col-span-full rounded-3xl border border-stone-200/80 bg-white px-6 py-16 text-center">
                    <h2 class="font-display text-2xl font-semibold text-[#141413]">No matches found</h2>
                    <p class="mt-2 mb-6 text-sm text-stone-500">Try searching with a different keyword or browse all collections.</p>
                    <a href="{{ route('products.index') }}" class="inline-block rounded-full bg-[#141413] px-7 py-3 text-xs font-semibold tracking-[0.14em] text-[#FAF9F6] uppercase transition hover:bg-[#2A2927]">
                        Browse All Products
                    </a>
                </div>
            @endforelse
            @include('partials.infinite-scroll')
        </div>
    </div>
</div>
@endsection

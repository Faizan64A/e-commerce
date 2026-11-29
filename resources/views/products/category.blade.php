@extends('layouts.store')

@section('title', $name.' — Ruh')

@section('content')
<div class="min-h-[60vh] bg-[#FAF9F6] font-catalog">
    <section class="border-b border-stone-200/80 bg-[#141413] text-[#FAF9F6]">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
            <nav class="mb-4 flex items-center gap-2 text-xs text-stone-400">
                <a href="{{ route('products.index') }}" class="transition hover:text-[#D4B483]">Home</a>
                <span>/</span>
                <span class="text-[#FAF9F6]">{{ $name }}</span>
            </nav>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-[#FAF9F6] sm:text-4xl lg:text-5xl">{{ $name }}</h1>
            <p class="mt-2 max-w-xl text-sm text-stone-300">Explore our curated {{ strtolower($name) }} collection.</p>
        </div>
    </section>

    <section class="border-b border-stone-200/70 bg-white/90">
        <div class="mx-auto max-w-7xl px-4 py-3.5 sm:px-6 lg:px-8">
            <div class="scrollbar-hide flex items-center gap-2.5 overflow-x-auto">
                <a href="{{ route('products.index') }}" class="shrink-0 rounded-full border border-stone-200 bg-[#FAF9F6] px-4 py-2 text-xs font-semibold tracking-wider text-stone-700 uppercase transition hover:border-[#B08D57] hover:text-[#141413]">All</a>
                <a href="{{ route('products.category', 'new-arrivals') }}" class="shrink-0 rounded-full px-4 py-2 text-xs font-semibold tracking-wider uppercase transition {{ $slug === 'new-arrivals' ? 'bg-[#141413] text-[#FAF9F6]' : 'border border-stone-200 bg-[#FAF9F6] text-stone-700 hover:border-[#B08D57] hover:text-[#141413]' }}">New Arrivals</a>
                @foreach ($storeCategories ?? [] as $category)
                    <a href="{{ route('products.category', $category->slug) }}" class="shrink-0 rounded-full px-4 py-2 text-xs font-semibold tracking-wider uppercase transition {{ $slug === $category->slug ? 'bg-[#141413] text-[#FAF9F6]' : 'border border-stone-200 bg-[#FAF9F6] text-stone-700 hover:border-[#B08D57] hover:text-[#141413]' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
        @if (! empty($subcategories))
            <div class="mb-8 flex flex-wrap items-center gap-2 border-b border-stone-200/80 pb-5">
                <span class="mr-2 text-[11px] font-bold tracking-[0.18em] text-stone-400 uppercase">Subcategories:</span>
                <a href="{{ route('products.category', $slug) }}" class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $activeSub === null ? 'bg-[#B08D57] text-[#141413]' : 'border border-stone-200 bg-white text-stone-700 hover:border-[#B08D57]' }}">
                    All {{ $name }}
                </a>
                @foreach ($subcategories as $sub)
                    <a href="{{ route('products.category', ['slug' => $slug, 'sub' => $sub['slug']]) }}" class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $activeSub === $sub['slug'] ? 'bg-[#B08D57] text-[#141413]' : 'border border-stone-200 bg-white text-stone-700 hover:border-[#B08D57]' }}">
                        {{ $sub['name'] }}
                    </a>
                @endforeach
            </div>
        @endif

        <div data-product-grid class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
            @forelse ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <div class="col-span-full rounded-2xl border border-stone-200 bg-white py-16 text-center text-stone-500">
                    No products in this category yet.
                </div>
            @endforelse
            @include('partials.infinite-scroll')
        </div>
    </div>
</div>
@endsection

@extends('layouts.store')

@section('title', $name.' — Ruh')

@section('content')
<div class="min-h-[60vh] bg-[#FAF9F6] font-catalog">
    <section class="border-b border-stone-200/80 bg-[#141413] text-[#FAF9F6]">
        <div class="site-container py-10 sm:py-14">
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
        <div class="site-container py-3.5">
            <div class="scrollbar-hide -mx-4 flex items-center gap-2.5 overflow-x-auto px-4 sm:mx-0 sm:px-0">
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

    <div class="site-container py-10 sm:py-14">
        @if (! empty($subcategories))
            <div class="mb-8 border-b border-stone-200/80 pb-6">
                <div data-subcat-marquee class="scrollbar-hide -mx-4 flex items-start gap-4 overflow-x-auto px-4 py-1 sm:mx-0 sm:gap-6 sm:px-1">
                    <a href="{{ route('products.category', $slug) }}" class="group flex w-[76px] shrink-0 flex-col items-center gap-2 text-center sm:w-[88px]">
                        <span class="flex h-16 w-16 items-center justify-center rounded-full transition duration-200 sm:h-20 sm:w-20 {{ $activeSub === null ? 'bg-[#141413] text-[#FAF9F6] ring-2 ring-[#B08D57] ring-offset-2 ring-offset-[#FAF9F6]' : 'border border-stone-200 bg-white text-[#141413] group-hover:border-[#B08D57]' }}">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/></svg>
                        </span>
                        <span class="line-clamp-2 text-xs leading-tight transition {{ $activeSub === null ? 'font-semibold text-[#141413]' : 'font-medium text-stone-600 group-hover:text-[#141413]' }}">
                            All {{ $name }}
                        </span>
                    </a>
                    @foreach ($subcategories as $sub)
                        <a href="{{ route('products.category', ['slug' => $slug, 'sub' => $sub['slug']]) }}" class="group flex w-[76px] shrink-0 flex-col items-center gap-2 text-center sm:w-[88px]">
                            <span class="flex h-16 w-16 items-center justify-center overflow-hidden rounded-full bg-white transition duration-200 sm:h-20 sm:w-20 {{ $activeSub === $sub['slug'] ? 'ring-2 ring-[#B08D57] ring-offset-2 ring-offset-[#FAF9F6]' : 'border border-stone-200 group-hover:border-[#B08D57]' }}">
                                @if (! empty($sub['image']))
                                    <img src="{{ $sub['image'] }}" alt="{{ $sub['name'] }}" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                @else
                                    <span class="flex h-full w-full items-center justify-center bg-stone-100 text-sm font-semibold tracking-wider text-stone-600 uppercase">
                                        {{ \Illuminate\Support\Str::substr($sub['name'], 0, 2) }}
                                    </span>
                                @endif
                            </span>
                            <span class="line-clamp-2 text-xs leading-tight transition {{ $activeSub === $sub['slug'] ? 'font-semibold text-[#141413]' : 'font-medium text-stone-600 group-hover:text-[#141413]' }}">
                                {{ $sub['name'] }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div data-product-grid class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6">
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

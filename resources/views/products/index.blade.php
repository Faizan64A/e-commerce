@extends('layouts.store')

@section('title', 'Ruh — Modern Fashion, Jewelry & Lifestyle Store')

@section('content')
<div class="bg-[#FAF9F6] font-catalog">
    {{-- Modern Luxury Hero --}}
    <section class="relative overflow-hidden border-b border-stone-200/80 bg-[#141413] text-[#FAF9F6]">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(176,141,87,0.28),transparent_50%)]"></div>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(176,141,87,0.12),transparent_45%)]"></div>

        <div class="relative site-container py-12 sm:py-16 lg:py-20">
            <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                {{-- Hero Copy --}}
                <div class="lg:col-span-6">
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 backdrop-blur-sm">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#B08D57]"></span>
                        <span class="text-[11px] font-semibold tracking-[0.2em] text-[#E5C99B] uppercase">
                            The New Standard · 2026
                        </span>
                    </div>

                    <h1 class="font-display text-4xl leading-[1.06] font-semibold tracking-tight text-[#FAF9F6] sm:text-5xl lg:text-[3.5rem]">
                        Elevated Style,<br>
                        <span class="text-[#D4B483]">Across Every Category.</span>
                    </h1>

                    <p class="mt-5 max-w-lg text-sm leading-relaxed text-stone-300 sm:text-base">
                        A modern destination for women&apos;s &amp; men&apos;s fashion, kids&apos; wear, fine jewelry, and timeless accessories — curated with uncompromising taste.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <a href="#departments" class="inline-flex items-center gap-2 rounded-full bg-[#B08D57] px-7 py-3.5 text-xs font-semibold tracking-[0.14em] text-[#141413] uppercase shadow-lg shadow-[#B08D57]/20 transition hover:bg-[#c4a068]">
                            Explore Departments
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                        <a href="{{ route('products.category', 'new-arrivals') }}" class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/5 px-7 py-3.5 text-xs font-semibold tracking-[0.14em] text-[#FAF9F6] uppercase backdrop-blur-sm transition hover:border-white/60 hover:bg-white/10">
                            New Arrivals
                        </a>
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-6 border-t border-white/10 pt-6">
                        <div>
                            <p class="font-display text-xl font-semibold text-[#FAF9F6] sm:text-2xl">5+</p>
                            <p class="mt-0.5 text-[11px] tracking-wider text-stone-400 uppercase">Departments</p>
                        </div>
                        <div>
                            <p class="font-display text-xl font-semibold text-[#FAF9F6] sm:text-2xl">100%</p>
                            <p class="mt-0.5 text-[11px] tracking-wider text-stone-400 uppercase">Curated Quality</p>
                        </div>
                        <div>
                            <p class="font-display text-xl font-semibold text-[#FAF9F6] sm:text-2xl">24h</p>
                            <p class="mt-0.5 text-[11px] tracking-wider text-stone-400 uppercase">Fast Dispatch</p>
                        </div>
                    </div>
                </div>

                {{-- Editorial Photo Bento Grid --}}
                <div class="grid grid-cols-12 gap-3 sm:gap-4 lg:col-span-6">
                    <a href="{{ route('products.category', 'women') }}" class="group relative col-span-7 aspect-[4/5] overflow-hidden rounded-3xl bg-stone-900">
                        <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=900&h=1100&fit=crop" alt="Women Fashion" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/15 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-5">
                            <span class="text-[10px] font-semibold tracking-[0.2em] text-[#D4B483] uppercase">Apparel</span>
                            <p class="mt-1 font-display text-xl font-semibold text-white">Women&apos;s Edit</p>
                        </div>
                    </a>

                    <div class="col-span-5 flex flex-col gap-3 sm:gap-4">
                        <a href="{{ route('products.category', 'men') }}" class="group relative flex-1 overflow-hidden rounded-3xl bg-stone-900">
                            <img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=700&h=600&fit=crop" alt="Men Collection" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-4">
                                <span class="text-[10px] font-semibold tracking-[0.2em] text-[#D4B483] uppercase">Menswear</span>
                                <p class="mt-0.5 font-display text-base font-semibold text-white">Men&apos;s Tailoring</p>
                            </div>
                        </a>

                        <a href="{{ route('products.category', 'jewelry') }}" class="group relative flex-1 overflow-hidden rounded-3xl bg-stone-900">
                            <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=700&h=600&fit=crop" alt="Fine Jewelry" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-4">
                                <span class="text-[10px] font-semibold tracking-[0.2em] text-[#D4B483] uppercase">Luxury</span>
                                <p class="mt-0.5 font-display text-base font-semibold text-white">Fine Jewelry</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Visual Shop by Department --}}
    <section id="departments" class="site-container pt-14 pb-6 sm:pt-18">
        <div class="mb-8 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="mb-1.5 text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">Departments</p>
                <h2 class="font-display text-3xl font-semibold tracking-tight text-[#141413] sm:text-4xl">
                    Shop by Category
                </h2>
            </div>
            <p class="max-w-md text-sm text-stone-500">
                Thoughtfully curated departments for every member of the family — from daily wear to statement jewelry.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-4 sm:gap-5 md:grid-cols-3 lg:grid-cols-5">
            {{-- Women --}}
            <a href="{{ route('products.category', 'women') }}" class="group relative aspect-[3/4] overflow-hidden rounded-2xl bg-stone-900 shadow-sm">
                <img src="https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=700&h=950&fit=crop" alt="Women" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-5">
                    <h3 class="font-display text-xl font-semibold text-white">Women</h3>
                    <p class="mt-0.5 text-xs text-stone-300">Pret, Lawn &amp; Formals</p>
                    <span class="relative mt-3 inline-flex items-center gap-1 text-[11px] font-semibold tracking-wider text-[#D4B483] uppercase after:absolute after:-bottom-0.5 after:left-0 after:h-px after:w-full after:origin-left after:scale-x-0 after:bg-[#D4B483] after:transition-transform after:duration-300 after:ease-out group-hover:after:scale-x-100 group-active:after:scale-x-100 group-focus-visible:after:scale-x-100">
                        Shop Now <span aria-hidden="true">&rarr;</span>
                    </span>
                </div>
            </a>

            {{-- Men --}}
            <a href="{{ route('products.category', 'men') }}" class="group relative aspect-[3/4] overflow-hidden rounded-2xl bg-stone-900 shadow-sm">
                <img src="https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?w=700&h=950&fit=crop" alt="Men" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-5">
                    <h3 class="font-display text-xl font-semibold text-white">Men</h3>
                    <p class="mt-0.5 text-xs text-stone-300">Kurtas &amp; Smart Casuals</p>
                    <span class="relative mt-3 inline-flex items-center gap-1 text-[11px] font-semibold tracking-wider text-[#D4B483] uppercase after:absolute after:-bottom-0.5 after:left-0 after:h-px after:w-full after:origin-left after:scale-x-0 after:bg-[#D4B483] after:transition-transform after:duration-300 after:ease-out group-hover:after:scale-x-100 group-active:after:scale-x-100 group-focus-visible:after:scale-x-100">
                        Explore <span aria-hidden="true">&rarr;</span>
                    </span>
                </div>
            </a>

            {{-- Kids --}}
            <a href="{{ route('products.category', 'kids') }}" class="group relative aspect-[3/4] overflow-hidden rounded-2xl bg-stone-900 shadow-sm">
                <img src="https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=700&h=950&fit=crop" alt="Kids" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-5">
                    <h3 class="font-display text-xl font-semibold text-white">Kids</h3>
                    <p class="mt-0.5 text-xs text-stone-300">Comfort &amp; Festive</p>
                    <span class="relative mt-3 inline-flex items-center gap-1 text-[11px] font-semibold tracking-wider text-[#D4B483] uppercase after:absolute after:-bottom-0.5 after:left-0 after:h-px after:w-full after:origin-left after:scale-x-0 after:bg-[#D4B483] after:transition-transform after:duration-300 after:ease-out group-hover:after:scale-x-100 group-active:after:scale-x-100 group-focus-visible:after:scale-x-100">
                        Explore <span aria-hidden="true">&rarr;</span>
                    </span>
                </div>
            </a>

            {{-- Jewelry --}}
            <a href="{{ route('products.category', 'jewelry') }}" class="group relative aspect-[3/4] overflow-hidden rounded-2xl bg-stone-900 shadow-sm">
                <img src="https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=700&h=950&fit=crop" alt="Jewelry" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-5">
                    <h3 class="font-display text-xl font-semibold text-white">Jewelry</h3>
                    <p class="mt-0.5 text-xs text-stone-300">Rings, Earrings &amp; Sets</p>
                    <span class="relative mt-3 inline-flex items-center gap-1 text-[11px] font-semibold tracking-wider text-[#D4B483] uppercase after:absolute after:-bottom-0.5 after:left-0 after:h-px after:w-full after:origin-left after:scale-x-0 after:bg-[#D4B483] after:transition-transform after:duration-300 after:ease-out group-hover:after:scale-x-100 group-active:after:scale-x-100 group-focus-visible:after:scale-x-100">
                        Shop Now <span aria-hidden="true">&rarr;</span>
                    </span>
                </div>
            </a>

            {{-- Accessories --}}
            <a href="{{ route('products.category', 'accessories') }}" class="group relative col-span-2 aspect-[16/9] overflow-hidden rounded-2xl bg-stone-900 shadow-sm md:col-span-1 md:aspect-[3/4]">
                <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=700&h=950&fit=crop" alt="Accessories" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-5">
                    <h3 class="font-display text-xl font-semibold text-white">Accessories</h3>
                    <p class="mt-0.5 text-xs text-stone-300">Bags, Shawls &amp; More</p>
                    <span class="relative mt-3 inline-flex items-center gap-1 text-[11px] font-semibold tracking-wider text-[#D4B483] uppercase after:absolute after:-bottom-0.5 after:left-0 after:h-px after:w-full after:origin-left after:scale-x-0 after:bg-[#D4B483] after:transition-transform after:duration-300 after:ease-out group-hover:after:scale-x-100 group-active:after:scale-x-100 group-focus-visible:after:scale-x-100">
                        Shop Now <span aria-hidden="true">&rarr;</span>
                    </span>
                </div>
            </a>
        </div>
    </section>

    {{-- Promotional Banners (After Shop by Category) --}}
    @foreach ($bannersAfterDepartments as $banner)
        @include('partials.promo-banner', ['banner' => $banner])
    @endforeach

    {{-- Category-wise Product Sections --}}
    <div id="latest-collection" class="divide-y divide-stone-200/70 pb-12 sm:pb-16">
        @forelse ($categorySections as $section)
            <section class="site-container py-10 sm:py-14">
                <div class="mb-7 flex items-center justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="h-8 w-1 shrink-0 rounded-full bg-[#B08D57]"></span>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold tracking-[0.2em] text-[#B08D57] uppercase sm:text-[11px] sm:tracking-[0.22em]">Curated Collection</p>
                            <h2 class="truncate font-display text-xl font-semibold tracking-tight text-[#141413] sm:text-3xl">
                                {{ $section['name'] }}
                            </h2>
                        </div>
                    </div>

                    <a
                        href="{{ route('products.category', $section['slug']) }}"
                        class="group inline-flex shrink-0 items-center gap-1.5 rounded-full bg-[#141413] px-3.5 py-2 text-[10px] font-semibold tracking-[0.14em] text-[#FAF9F6] uppercase transition duration-300 hover:bg-[#B08D57] hover:text-[#141413] sm:gap-2 sm:px-5 sm:py-2.5 sm:text-[11px] sm:tracking-[0.16em]"
                    >
                        <span>View All</span>
                        <svg class="h-3 w-3 transition-transform duration-300 group-hover:translate-x-0.5 sm:h-3.5 sm:w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-4">
                    @foreach ($section['products'] as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </section>

            {{-- Promotional Banners After This Category --}}
            @foreach ($bannersAfterCategory[$section['id']] ?? [] as $banner)
                @include('partials.promo-banner', ['banner' => $banner])
            @endforeach
        @empty
            <div class="site-container py-12">
                <div class="rounded-2xl border border-stone-200 bg-white py-16 text-center text-stone-500">
                    No products found.
                </div>
            </div>
        @endforelse

        {{-- Bottom Promotional Banners --}}
        @foreach ($bannersBottom as $banner)
            @include('partials.promo-banner', ['banner' => $banner])
        @endforeach
    </div>

    {{-- Brand Promise Strip --}}
    <!-- <section class="border-t border-stone-200/80 bg-white">
        <div class="site-container py-10">
            <div class="grid grid-cols-2 gap-6 lg:grid-cols-4">
                <div class="border-l-2 border-[#B08D57] pl-4">
                    <p class="text-xs font-bold tracking-wider text-[#141413] uppercase">Multi-Category</p>
                    <p class="mt-1 text-xs text-stone-500">Fashion, kids &amp; jewelry under one roof.</p>
                </div>
                <div class="border-l-2 border-stone-200 pl-4">
                    <p class="text-xs font-bold tracking-wider text-[#141413] uppercase">Express Delivery</p>
                    <p class="mt-1 text-xs text-stone-500">Fast nationwide shipping to your door.</p>
                </div>
                <div class="border-l-2 border-stone-200 pl-4">
                    <p class="text-xs font-bold tracking-wider text-[#141413] uppercase">Easy Returns</p>
                    <p class="mt-1 text-xs text-stone-500">14-day hassle-free exchange policy.</p>
                </div>
                <div class="border-l-2 border-stone-200 pl-4">
                    <p class="text-xs font-bold tracking-wider text-[#141413] uppercase">Premium Craft</p>
                    <p class="mt-1 text-xs text-stone-500">Quality-checked fabrics &amp; finishes.</p>
                </div>
            </div>
        </div>
    </section> -->
</div>
@endsection

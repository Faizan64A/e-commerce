@extends('layouts.store')

@section('title', 'About Us — Revecart Pakistan')
@section('meta_description', 'Discover Revecart — Pakistan’s modern multi-category lifestyle store offering men & women apparel, makeup & beauty, jewelry, handbags, and curated essentials.')

@section('content')
<div class="min-h-screen bg-[#FAF9F6] text-[#141413]">
    {{-- 1. Editorial Hero Section --}}
    <section class="relative overflow-hidden bg-[#141413] text-[#FAF9F6]">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(176,141,87,0.24),transparent_55%)]"></div>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(176,141,87,0.12),transparent_50%)]"></div>

        <div class="site-container relative py-16 sm:py-24 lg:py-28">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-6">
                    <div class="mb-6 inline-flex items-center gap-2.5 rounded-full border border-[#B08D57]/40 bg-[#B08D57]/10 px-4 py-1.5">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#B08D57]"></span>
                        <span class="text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">Lahore &bull; Karachi &bull; Islamabad &bull; Nationwide</span>
                    </div>

                    <h1 class="font-display text-4xl font-semibold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                        Fashion, Beauty &amp; Lifestyle,
                        <span class="mt-1 block text-[#B08D57]">Curated for Modern Pakistan.</span>
                    </h1>

                    <p class="mt-6 max-w-xl text-sm leading-relaxed text-stone-300 sm:text-base">
                        Born in Lahore, Revecart is your all-in-one destination for men’s &amp; women’s apparel, authentic makeup &amp; skincare, statement jewelry, structured handbags, and everyday lifestyle essentials—delivered nationwide from Khyber to Karachi.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#B08D57] px-7 py-3.5 text-xs font-bold tracking-[0.16em] text-[#141413] uppercase transition hover:bg-[#c4a16a]">
                            Explore All Categories
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-full border border-stone-700 bg-white/5 px-7 py-3.5 text-xs font-bold tracking-[0.16em] text-[#FAF9F6] uppercase transition hover:border-[#B08D57] hover:text-[#B08D57]">
                            Visit &amp; Contact
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative mx-auto max-w-xl lg:max-w-none">
                        <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-stone-900 shadow-2xl">
                            <img
                                src="{{ asset('images/about/hero-atelier.jpg') }}"
                                alt="Revecart modern Pakistani fashion and lifestyle atelier"
                                class="h-[340px] w-full object-cover object-center sm:h-[440px]"
                            >
                        </div>
                        <div class="absolute -bottom-5 left-4 rounded-2xl border border-white/15 bg-[#1c1c1a]/90 px-5 py-4 shadow-xl backdrop-blur-md sm:left-6">
                            <p class="text-[10px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Complete Lifestyle Store</p>
                            <p class="mt-0.5 font-display text-lg font-semibold text-white">Apparel &bull; Beauty &bull; Jewelry &bull; Purses</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Key Metrics Strip --}}
    <section class="border-b border-stone-200/80 bg-white">
        <div class="site-container py-10">
            <div class="grid grid-cols-2 gap-6 text-center md:grid-cols-4 md:divide-x md:divide-stone-200/80">
                <div class="px-2">
                    <p class="font-display text-3xl font-semibold text-[#141413] sm:text-4xl">120+</p>
                    <p class="mt-1 text-xs font-semibold tracking-[0.14em] text-stone-500 uppercase">Cities Across Pakistan</p>
                </div>
                <div class="px-2">
                    <p class="font-display text-3xl font-semibold text-[#141413] sm:text-4xl">5+</p>
                    <p class="mt-1 text-xs font-semibold tracking-[0.14em] text-stone-500 uppercase">Curated Lifestyle Categories</p>
                </div>
                <div class="px-2">
                    <p class="font-display text-3xl font-semibold text-[#B08D57] sm:text-4xl">₨2,000+</p>
                    <p class="mt-1 text-xs font-semibold tracking-[0.14em] text-stone-500 uppercase">Free Nationwide Shipping</p>
                </div>
                <div class="px-2">
                    <p class="font-display text-3xl font-semibold text-[#141413] sm:text-4xl">14 Days</p>
                    <p class="mt-1 text-xs font-semibold tracking-[0.14em] text-stone-500 uppercase">Hassle-Free Exchange</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Our Story & Multi-Category Vision --}}
    <section class="site-container py-16 sm:py-24">
        <div class="grid items-center gap-12 lg:grid-cols-12">
            <div class="lg:col-span-6">
                <div class="grid grid-cols-2 gap-4 sm:gap-5">
                    <div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white shadow-sm">
                        <img
                            src="{{ asset('images/about/craft-fabrics.jpg') }}"
                            alt="Breathable Pakistani cotton, linen, and raw silk textiles"
                            class="h-64 w-full object-cover transition duration-500 hover:scale-105 sm:h-80"
                            loading="lazy"
                        >
                    </div>
                    <div class="mt-8 overflow-hidden rounded-3xl border border-stone-200/80 bg-white shadow-sm">
                        <img
                            src="{{ asset('images/about/jewelry-handbags.jpg') }}"
                            alt="Curated handbags and antique-gold jewelry"
                            class="h-64 w-full object-cover transition duration-500 hover:scale-105 sm:h-80"
                            loading="lazy"
                        >
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <p class="text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">Our Story</p>
                <h2 class="mt-3 font-display text-3xl font-semibold leading-tight text-[#141413] sm:text-4xl">
                    One Trusted Destination for Wardrobe, Beauty &amp; Accessories
                </h2>
                <div class="mt-6 space-y-4 text-sm leading-relaxed text-stone-600 sm:text-base">
                    <p>
                        Revecart was built with a simple vision: Pakistani shoppers shouldn’t have to jump between dozens of unreliable stores to find quality clothing, genuine makeup, refined jewelry, and everyday handbags.
                    </p>
                    <p>
                        From breathable men’s and women’s pret tailored for Pakistan’s seasons to authentic beauty essentials, statement earrings, and structured purses, every single item in our catalog is hand-selected for quality, longevity, and honest PKR value.
                    </p>
                    <p>
                        Whether you are shopping from Lahore, Karachi, Islamabad, Faisalabad, Multan, or Peshawar, our team inspects every order before dispatch and supports you at every step via WhatsApp.
                    </p>
                </div>

                <div class="mt-8 rounded-2xl border border-[#B08D57]/30 bg-[#F3F1EC] p-6">
                    <p class="font-display text-base italic leading-relaxed text-[#141413]">
                        “From what you wear to the finishing touches you carry—every detail should feel effortless, authentic, and unmistakably yours.”
                    </p>
                    <p class="mt-2.5 text-xs font-bold tracking-[0.16em] text-[#B08D57] uppercase">— The Revecart Team, Lahore</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. What We Curate (Multi-Category Showcase) --}}
    <section class="border-y border-stone-200/80 bg-white py-16 sm:py-24">
        <div class="site-container">
            <div class="mb-12 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">Our Collections</p>
                    <h2 class="mt-2 font-display text-3xl font-semibold text-[#141413] sm:text-4xl">Everything You Need, Thoughtfully Curated</h2>
                </div>
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.16em] text-[#B08D57] uppercase transition hover:text-[#141413]">
                    Browse Full Catalog
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('products.index') }}" class="group relative overflow-hidden rounded-3xl bg-[#141413] shadow-sm">
                    <img
                        src="{{ asset('images/about/hero-atelier.jpg') }}"
                        alt="Men and Women Apparel"
                        class="h-80 w-full object-cover opacity-85 transition duration-500 group-hover:scale-105 group-hover:opacity-70"
                        loading="lazy"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-[#141413] via-[#141413]/35 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">01 &bull; Apparel</span>
                        <h3 class="mt-1 font-display text-xl font-semibold">Men &amp; Women Pret</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-stone-200">
                            Modern kurtas, everyday separates, and tailored seasonal wear for him and her.
                        </p>
                    </div>
                </a>

                <a href="{{ route('products.index') }}" class="group relative overflow-hidden rounded-3xl bg-[#141413] shadow-sm">
                    <img
                        src="{{ asset('images/about/makeup-beauty.jpg') }}"
                        alt="Makeup and Beauty"
                        class="h-80 w-full object-cover opacity-85 transition duration-500 group-hover:scale-105 group-hover:opacity-70"
                        loading="lazy"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-[#141413] via-[#141413]/35 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">02 &bull; Beauty</span>
                        <h3 class="mt-1 font-display text-xl font-semibold">Makeup &amp; Skincare</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-stone-200">
                            100% authentic lip colors, compacts, serums, and daily beauty essentials.
                        </p>
                    </div>
                </a>

                <a href="{{ route('products.index') }}" class="group relative overflow-hidden rounded-3xl bg-[#141413] shadow-sm">
                    <img
                        src="{{ asset('images/about/jewelry-handbags.jpg') }}"
                        alt="Jewelry and Handbags"
                        class="h-80 w-full object-cover opacity-85 transition duration-500 group-hover:scale-105 group-hover:opacity-70"
                        loading="lazy"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-[#141413] via-[#141413]/35 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">03 &bull; Accessories</span>
                        <h3 class="mt-1 font-display text-xl font-semibold">Jewelry &amp; Purses</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-stone-200">
                            Structured handbags, clutches, earrings, bangles, and minimalist everyday pieces.
                        </p>
                    </div>
                </a>

                <a href="{{ route('products.index') }}" class="group relative overflow-hidden rounded-3xl bg-[#141413] shadow-sm">
                    <img
                        src="{{ asset('images/about/boutique-packaging.jpg') }}"
                        alt="Gift Sets and Lifestyle"
                        class="h-80 w-full object-cover opacity-85 transition duration-500 group-hover:scale-105 group-hover:opacity-70"
                        loading="lazy"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-[#141413] via-[#141413]/35 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">04 &bull; Gifting</span>
                        <h3 class="mt-1 font-display text-xl font-semibold">Curated Gift Boxes</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-stone-200">
                            Signature boutique packaging ready for Eid, weddings, birthdays, and celebrations.
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- 5. The Atelier Standard (Craft & Quality Bento) --}}
    <section class="border-b border-stone-200/80 bg-[#F3F1EC] py-16 sm:py-24">
        <div class="site-container">
            <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">Quality Without Compromise</p>
                    <h2 class="mt-2 font-display text-3xl font-semibold text-[#141413] sm:text-4xl">The Revecart Standard</h2>
                </div>
                <p class="max-w-md text-sm text-stone-600">
                    Whether it’s a stitched outfit, a skincare serum, or a leather purse, every product passes three strict checks.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white shadow-sm">
                    <img
                        src="{{ asset('images/about/craft-fabrics.jpg') }}"
                        alt="Climate-ready natural fabrics"
                        class="h-56 w-full object-cover"
                        loading="lazy"
                    >
                    <div class="p-6">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">01 &bull; Materials</span>
                        <h3 class="mt-1 font-display text-xl font-semibold text-[#141413]">Authentic &amp; Climate-Ready</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-500">
                            Breathable cottons, fine linens, and verified beauty &amp; accessory materials suited for Pakistan’s weather.
                        </p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white shadow-sm">
                    <img
                        src="{{ asset('images/about/tailoring-studio.jpg') }}"
                        alt="Precision tailoring and inspection"
                        class="h-56 w-full object-cover"
                        loading="lazy"
                    >
                    <div class="p-6">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">02 &bull; Inspection</span>
                        <h3 class="mt-1 font-display text-xl font-semibold text-[#141413]">Multi-Point Studio Check</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-500">
                            Every stitch, zipper, clasp, and cosmetic seal is inspected by our Lahore team before dispatch.
                        </p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white shadow-sm">
                    <img
                        src="{{ asset('images/about/boutique-packaging.jpg') }}"
                        alt="Boutique rigid box packaging"
                        class="h-56 w-full object-cover"
                        loading="lazy"
                    >
                    <div class="p-6">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">03 &bull; Presentation</span>
                        <h3 class="mt-1 font-display text-xl font-semibold text-[#141413]">Protected Boutique Packing</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-500">
                            Cushioned, tamper-safe packaging ensures delicate jewelry, makeup, and apparel arrive pristine.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. How Your Order Reaches You (3-Step Timeline) --}}
    <section class="site-container py-16 sm:py-24">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">From Lahore to Your Doorstep</p>
            <h2 class="mt-2 font-display text-3xl font-semibold text-[#141413] sm:text-4xl">Seamless Shopping Across Pakistan</h2>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            <div class="relative rounded-3xl border border-stone-200/80 bg-white p-7">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#141413] font-display text-sm font-semibold text-[#B08D57]">01</span>
                <h3 class="mt-4 font-display text-xl font-semibold text-[#141413]">Curated &amp; Verified</h3>
                <p class="mt-2 text-sm leading-relaxed text-stone-500">
                    Your order is picked, quality-checked, and packed at our Lahore fulfillment studio within hours.
                </p>
            </div>
            <div class="relative rounded-3xl border border-stone-200/80 bg-white p-7">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#141413] font-display text-sm font-semibold text-[#B08D57]">02</span>
                <h3 class="mt-4 font-display text-xl font-semibold text-[#141413]">Express Nationwide Courier</h3>
                <p class="mt-2 text-sm leading-relaxed text-stone-500">
                    Dispatched via trusted courier partners to 120+ cities—with free shipping on orders over ₨2,000.
                </p>
            </div>
            <div class="relative rounded-3xl border border-stone-200/80 bg-white p-7">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#141413] font-display text-sm font-semibold text-[#B08D57]">03</span>
                <h3 class="mt-4 font-display text-xl font-semibold text-[#141413]">Doorstep COD &amp; Support</h3>
                <p class="mt-2 text-sm leading-relaxed text-stone-500">
                    Pay with Cash on Delivery or online, backed by our 14-day exchange policy and WhatsApp care.
                </p>
            </div>
        </div>
    </section>

    {{-- 7. Why Shop With Us (Pakistan-Focused Pillars) --}}
    <section class="border-y border-stone-200/80 bg-white py-16 sm:py-24">
        <div class="site-container">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">The Revecart Promise</p>
                <h2 class="mt-2 font-display text-3xl font-semibold text-[#141413] sm:text-4xl">Built Around Trust &amp; Convenience</h2>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-3xl border border-stone-200/80 bg-[#FAF9F6] p-6 transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-[#B08D57] shadow-xs">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-lg font-semibold text-[#141413]">Cash on Delivery</h3>
                    <p class="mt-2 text-sm leading-relaxed text-stone-500">Pay conveniently at your doorstep anywhere in Pakistan, or choose seamless online checkout.</p>
                </div>

                <div class="rounded-3xl border border-stone-200/80 bg-[#FAF9F6] p-6 transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-[#B08D57] shadow-xs">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-lg font-semibold text-[#141413]">Express Dispatch</h3>
                    <p class="mt-2 text-sm leading-relaxed text-stone-500">Fast dispatch from our Lahore hub with reliable delivery to both major and remote cities.</p>
                </div>

                <div class="rounded-3xl border border-stone-200/80 bg-[#FAF9F6] p-6 transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-[#B08D57] shadow-xs">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-lg font-semibold text-[#141413]">100% Authentic</h3>
                    <p class="mt-2 text-sm leading-relaxed text-stone-500">Every garment, cosmetic, jewelry piece, and handbag is verified before dispatch.</p>
                </div>

                <div class="rounded-3xl border border-stone-200/80 bg-[#FAF9F6] p-6 transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-[#B08D57] shadow-xs">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-lg font-semibold text-[#141413]">WhatsApp Concierge</h3>
                    <p class="mt-2 text-sm leading-relaxed text-stone-500">Need shade advice, sizing help, or order updates? Our Lahore team is one message away.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. Quick Answers (FAQ Accordion) --}}
    <section class="site-container py-16 sm:py-24">
        <div class="mx-auto max-w-3xl">
            <div class="text-center">
                <p class="text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">Common Questions</p>
                <h2 class="mt-2 font-display text-3xl font-semibold text-[#141413] sm:text-4xl">Everything You Should Know</h2>
            </div>

            <div class="mt-10 space-y-3">
                <details class="group rounded-2xl border border-stone-200/80 bg-white p-5 transition open:shadow-sm" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-base font-semibold text-[#141413] sm:text-lg">
                        Do you deliver Cash on Delivery (COD) across all of Pakistan?
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#F3F1EC] text-[#B08D57] transition group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-stone-600">
                        Yes! We deliver via Cash on Delivery to over 120 cities across Pakistan—including Lahore, Karachi, Islamabad, Rawalpindi, Faisalabad, Multan, Peshawar, Quetta, and Sialkot. Orders above ₨2,000 qualify for free nationwide shipping.
                    </p>
                </details>

                <details class="group rounded-2xl border border-stone-200/80 bg-white p-5 transition open:shadow-sm">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-base font-semibold text-[#141413] sm:text-lg">
                        Are your makeup, skincare, and jewelry items authentic?
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#F3F1EC] text-[#B08D57] transition group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-stone-600">
                        100%. Every beauty product is sourced through verified suppliers with intact seals, and our jewelry and handbags are inspected for clasp strength, finish, and durability before packing.
                    </p>
                </details>

                <details class="group rounded-2xl border border-stone-200/80 bg-white p-5 transition open:shadow-sm">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-base font-semibold text-[#141413] sm:text-lg">
                        What if a clothing size or item doesn’t fit?
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#F3F1EC] text-[#B08D57] transition group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-stone-600">
                        We offer a straightforward 14-day exchange policy on unused, unwashed items with original tags and packaging. Just message our team on WhatsApp with your order number.
                    </p>
                </details>

                <details class="group rounded-2xl border border-stone-200/80 bg-white p-5 transition open:shadow-sm">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-base font-semibold text-[#141413] sm:text-lg">
                        Can I order mixed items (apparel, makeup, purse, jewelry) in one parcel?
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#F3F1EC] text-[#B08D57] transition group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-stone-600">
                        Yes! You can combine men’s &amp; women’s apparel, makeup, jewelry, and handbags in a single cart and receive everything together in protective boutique packaging.
                    </p>
                </details>
            </div>
        </div>
    </section>

    {{-- 9. Bottom CTA Banner --}}
    <section class="site-container pb-20">
        <div class="relative overflow-hidden rounded-[2rem] bg-[#141413] px-6 py-14 text-center text-[#FAF9F6] sm:px-12 sm:py-16">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(176,141,87,0.22),transparent_65%)]"></div>
            <div class="relative mx-auto max-w-2xl">
                <p class="text-[11px] font-bold tracking-[0.24em] text-[#B08D57] uppercase">Ready to Experience Revecart?</p>
                <h2 class="mt-3 font-display text-3xl font-semibold sm:text-4xl">Elevate Your Style, Beauty &amp; Everyday Carry</h2>
                <p class="mt-4 text-sm leading-relaxed text-stone-300 sm:text-base">
                    Explore men’s &amp; women’s fashion, makeup, jewelry, and handbags—with complimentary shipping across Pakistan on orders over ₨2,000.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#B08D57] px-8 py-3.5 text-xs font-bold tracking-[0.16em] text-[#141413] uppercase transition hover:bg-[#c4a16a]">
                        Shop Now
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-full border border-stone-700 px-8 py-3.5 text-xs font-bold tracking-[0.16em] text-white uppercase transition hover:border-[#B08D57] hover:text-[#B08D57]">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

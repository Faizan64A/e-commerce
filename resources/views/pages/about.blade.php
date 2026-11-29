@extends('layouts.store')

@section('title', 'About Us — RUHZA')

@section('content')
<div class="min-h-screen bg-[#FAF9F6]">
    {{-- Header Banner --}}
    <section class="border-b border-stone-200/80 bg-[#141413] py-16 text-[#FAF9F6] sm:py-20">
        <div class="mx-auto max-w-5xl px-4 text-center sm:px-6">
            <p class="mb-3 text-[11px] font-bold tracking-[0.24em] text-[#B08D57] uppercase">Our Story</p>
            <h1 class="font-display text-4xl font-semibold tracking-tight sm:text-5xl">About RUHZA</h1>
            <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-stone-300 sm:text-base">
                A modern curated store from Lahore — bringing together timeless design, everyday utility, and refined craftsmanship.
            </p>
        </div>
    </section>

    {{-- Content --}}
    <div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-8 md:grid-cols-3">
            <div class="rounded-3xl border border-stone-200/80 bg-white p-7 md:col-span-2">
                <h2 class="font-display mb-4 text-2xl font-semibold text-[#141413]">Crafted for Everyday Living</h2>
                <div class="space-y-4 text-sm leading-relaxed text-stone-600 sm:text-base">
                    <p>
                        RUHZA is built around a simple philosophy: every product you bring into your wardrobe or home should balance enduring quality with understated elegance.
                    </p>
                    <p>
                        From breathable seasonal apparel and tailored formals to thoughtfully selected lifestyle accessories, every item in our catalog is vetted for material integrity, finish, and daily comfort.
                    </p>
                    <p>
                        We deliver nationwide across Pakistan with transparent pricing, reliable dispatch, and responsive client care.
                    </p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-3xl border border-stone-200/80 bg-white p-6">
                    <p class="text-[11px] font-bold tracking-[0.18em] text-[#B08D57] uppercase">Quality First</p>
                    <h3 class="mt-1 font-display text-xl font-semibold text-[#141413]">Curated Standards</h3>
                    <p class="mt-2 text-sm text-stone-500">Every piece is inspected before dispatch to ensure zero compromise on finish.</p>
                </div>
                <div class="rounded-3xl border border-stone-200/80 bg-white p-6">
                    <p class="text-[11px] font-bold tracking-[0.18em] text-[#B08D57] uppercase">Nationwide</p>
                    <h3 class="mt-1 font-display text-xl font-semibold text-[#141413]">Express Delivery</h3>
                    <p class="mt-2 text-sm text-stone-500">Complimentary shipping across Pakistan on orders over ₨2,000.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

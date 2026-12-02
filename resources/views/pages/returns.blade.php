@extends('layouts.store')

@section('title', 'Returns & Exchanges — Revecart')
@section('meta_description', 'Revecart offers a hassle-free 2-day return and exchange policy from the date of delivery across Pakistan.')

@section('content')
<div class="min-h-screen bg-[#FAF9F6]">
    {{-- Header Banner --}}
    <section class="bg-[#141413] py-14 text-[#FAF9F6] sm:py-18">
        <div class="site-container">
            <p class="text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">Client Care</p>
            <h1 class="mt-2 font-display text-3xl font-bold tracking-tight sm:text-5xl">Returns &amp; Exchanges</h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-stone-300 sm:text-base">
                Shop with confidence at Revecart. You have <strong class="text-white">2 days from delivery</strong> to request a return or size exchange on eligible items.
            </p>
        </div>
    </section>

    <section class="site-container space-y-8 py-12 sm:py-16">
        {{-- Key Highlights --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-3xl border border-stone-200/80 bg-white p-6">
                <p class="text-xs font-bold tracking-[0.16em] text-[#B08D57] uppercase">Return Window</p>
                <p class="mt-2 font-display text-3xl font-bold text-[#141413]">2 Days</p>
                <p class="mt-1 text-xs leading-relaxed text-stone-500">From the date your order is delivered to your doorstep.</p>
            </div>
            <div class="rounded-3xl border border-stone-200/80 bg-white p-6">
                <p class="text-xs font-bold tracking-[0.16em] text-[#B08D57] uppercase">Size Exchanges</p>
                <p class="mt-2 font-display text-3xl font-bold text-[#141413]">Easy Swap</p>
                <p class="mt-1 text-xs leading-relaxed text-stone-500">Need a different size? Request a quick exchange subject to stock.</p>
            </div>
            <div class="rounded-3xl border border-stone-200/80 bg-white p-6">
                <p class="text-xs font-bold tracking-[0.16em] text-[#B08D57] uppercase">Damaged / Wrong Item</p>
                <p class="mt-2 font-display text-3xl font-bold text-[#141413]">100% Covered</p>
                <p class="mt-1 text-xs leading-relaxed text-stone-500">Free replacement or full refund if your item arrives defective.</p>
            </div>
        </div>

        {{-- How it works --}}
        <div class="rounded-3xl border border-stone-200/80 bg-white p-6 sm:p-8">
            <p class="text-[11px] font-bold tracking-[0.18em] text-[#B08D57] uppercase">Simple Process</p>
            <h2 class="mt-1 font-display text-2xl font-semibold text-[#141413]">How to Request a Return or Exchange</h2>
            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl bg-[#FAF9F6] p-4">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#141413] text-xs font-bold text-[#B08D57]">01</span>
                    <h3 class="mt-3 text-sm font-semibold text-[#141413]">Contact Within 2 Days</h3>
                    <p class="mt-1 text-xs leading-relaxed text-stone-500">Message us on WhatsApp or email <span class="font-medium text-[#141413]">support@revecart.com</span> within 48 hours of delivery.</p>
                </div>
                <div class="rounded-2xl bg-[#FAF9F6] p-4">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#141413] text-xs font-bold text-[#B08D57]">02</span>
                    <h3 class="mt-3 text-sm font-semibold text-[#141413]">Share Order Details</h3>
                    <p class="mt-1 text-xs leading-relaxed text-stone-500">Send your Order ID (e.g. RC-XXXXXX) along with clear photos if the item is damaged or incorrect.</p>
                </div>
                <div class="rounded-2xl bg-[#FAF9F6] p-4">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#141413] text-xs font-bold text-[#B08D57]">03</span>
                    <h3 class="mt-3 text-sm font-semibold text-[#141413]">Pickup / Dispatch</h3>
                    <p class="mt-1 text-xs leading-relaxed text-stone-500">Keep the item unused with original tags &amp; packaging ready for our courier partner.</p>
                </div>
                <div class="rounded-2xl bg-[#FAF9F6] p-4">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#141413] text-xs font-bold text-[#B08D57]">04</span>
                    <h3 class="mt-3 text-sm font-semibold text-[#141413]">Refund or Exchange</h3>
                    <p class="mt-1 text-xs leading-relaxed text-stone-500">Once inspected, your replacement or refund (JazzCash / EasyPaisa / Bank) is processed within 3–5 working days.</p>
                </div>
            </div>
        </div>

        {{-- Eligibility & Non-returnable --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div class="rounded-3xl border border-stone-200/80 bg-white p-6 sm:p-8">
                <h2 class="font-display text-xl font-semibold text-[#141413]">Eligible for Return</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-stone-600">
                    <li class="flex items-start gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#B08D57]"></span><span>Requested within <strong>2 days</strong> of delivery.</span></li>
                    <li class="flex items-start gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#B08D57]"></span><span>Item is unused, unwashed, and unworn.</span></li>
                    <li class="flex items-start gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#B08D57]"></span><span>All original tags, labels, and packaging are intact.</span></li>
                    <li class="flex items-start gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#B08D57]"></span><span>Defective, damaged, or wrong item delivered.</span></li>
                </ul>
            </div>
            <div class="rounded-3xl border border-stone-200/80 bg-white p-6 sm:p-8">
                <h2 class="font-display text-xl font-semibold text-[#141413]">Non-Returnable Items</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-stone-600">
                    <li class="flex items-start gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-stone-400"></span><span>Requests made after the 2-day window has passed.</span></li>
                    <li class="flex items-start gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-stone-400"></span><span>Items showing signs of wear, perfume, washing, or alteration.</span></li>
                    <li class="flex items-start gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-stone-400"></span><span>Clearance/final-sale items (unless received damaged).</span></li>
                    <li class="flex items-start gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-stone-400"></span><span>Accessories without original sealed packaging.</span></li>
                </ul>
            </div>
        </div>

        {{-- Support CTA --}}
        <div class="flex flex-col justify-between gap-4 rounded-3xl border border-[#B08D57]/30 bg-[#FAF8F4] p-6 sm:flex-row sm:items-center sm:p-8">
            <div>
                <p class="text-[11px] font-bold tracking-[0.18em] text-[#B08D57] uppercase">Need Help With an Order?</p>
                <h3 class="mt-1 font-display text-lg font-semibold text-[#141413]">Start your 2-day return or exchange now</h3>
                <p class="mt-1 text-sm text-stone-600">Message us directly on WhatsApp (<span class="font-semibold text-[#141413]">03084290520</span>) or email <span class="font-semibold text-[#141413]">support@revecart.com</span>.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="https://wa.me/923084290520?text={{ urlencode('Assalam-o-Alaikum Revecart! I would like to request a return or exchange for my order.') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center rounded-full bg-[#25D366] px-5 py-3 text-xs font-bold tracking-[0.12em] text-white uppercase transition hover:bg-[#20bd5a]">
                    WhatsApp Support
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center rounded-full bg-[#141413] px-5 py-3 text-xs font-bold tracking-[0.12em] text-white uppercase transition hover:bg-[#B08D57]">
                    Contact Us
                </a>
            </div>
        </div>
    </section>
</div>
@endsection

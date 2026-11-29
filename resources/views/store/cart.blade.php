@extends('layouts.store')

@section('title', 'Your Shopping Bag — Revecart')

@section('content')
<div class="min-h-[70vh] bg-[#FAF9F6]">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
        <div class="mb-10 text-center">
            <p class="mb-2 text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Revecart Atelier</p>
            <h2 class="font-display text-3xl font-semibold text-[#141413] sm:text-4xl">Your Shopping Bag</h2>
        </div>

        <div id="cart-empty" class="{{ count($lines) ? 'hidden' : 'flex' }} flex-col items-center justify-center rounded-3xl border border-stone-200/80 bg-white py-20 text-center">
            <p class="mb-6 text-base text-stone-500">Your shopping bag is currently empty.</p>
            <a href="{{ route('products.index') }}" class="rounded-full bg-[#141413] px-8 py-3.5 text-xs font-semibold tracking-[0.14em] text-[#FAF9F6] uppercase transition hover:bg-[#2A2927]">
                Continue Shopping
            </a>
        </div>

        <div id="cart-filled" class="{{ count($lines) ? 'grid' : 'hidden' }} grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="rounded-3xl border border-stone-200/80 bg-white p-5 sm:p-7 lg:col-span-2">
                <h3 class="mb-6 border-b border-stone-100 pb-4 font-display text-xl font-semibold text-[#141413] sm:text-2xl">Selected Pieces</h3>
                <div id="cart-skeleton" class="hidden space-y-4" aria-hidden="true">
                    @for ($i = 0; $i < 3; $i++)
                        <div class="flex gap-4">
                            <div class="skeleton h-24 w-24 rounded-xl"></div>
                            <div class="flex-1 space-y-3 py-2">
                                <div class="skeleton h-4 w-2/3 rounded-full"></div>
                                <div class="skeleton h-3 w-1/3 rounded-full"></div>
                                <div class="skeleton h-8 w-28 rounded-full"></div>
                            </div>
                        </div>
                    @endfor
                </div>
                <div id="cart-items">
                    @include('partials.cart-items', ['lines' => $lines])
                </div>
            </div>
            <div class="sticky top-28 h-fit rounded-3xl border border-stone-200/80 bg-white p-6 sm:p-7">
                <h3 class="mb-6 border-b border-stone-100 pb-4 font-display text-xl font-semibold text-[#141413]">Order Summary</h3>
                <div id="cart-summary" class="space-y-4 text-sm text-stone-700">
                    @include('partials.cart-summary', ['lines' => $lines, 'subtotal' => $subtotal])
                </div>
                <a href="{{ route('checkout') }}?source=cart" class="mt-8 block w-full rounded-full bg-[#141413] py-3.5 text-center text-xs font-semibold tracking-[0.16em] text-[#FAF9F6] uppercase transition hover:bg-[#2A2927]">
                    Proceed to Checkout
                </a>
                <a href="{{ route('products.index') }}" class="mt-3 block w-full rounded-full border border-stone-300 py-3.5 text-center text-xs font-semibold tracking-[0.14em] text-[#141413] uppercase transition hover:border-[#141413]">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

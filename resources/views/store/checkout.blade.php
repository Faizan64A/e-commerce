@extends('layouts.store')

@section('title', 'Secure Checkout — Revecart')

@section('content')
<div class="min-h-screen bg-[#FAF9F6]">
    <div class="site-container py-8 sm:py-12">
        <div class="mb-8 text-center sm:mb-12">
            <p class="mb-2 text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Secure Order</p>
            <h1 class="font-display text-3xl font-semibold text-[#141413] sm:text-4xl">Checkout</h1>
            <p class="mt-1.5 text-sm text-stone-500">Complete your delivery and payment details</p>
        </div>

        <div class="mx-auto grid max-w-site grid-cols-1 gap-8 xl:grid-cols-3">
            <div class="space-y-8 xl:col-span-2">
                <div class="rounded-3xl border border-stone-200/80 bg-white">
                    <div class="rounded-t-3xl border-b border-stone-100 bg-[#141413] px-6 py-5 text-[#FAF9F6]">
                        <h2 class="font-display text-xl font-semibold">Shipping Address</h2>
                        <p class="mt-1 text-xs text-stone-400">Enter your details for nationwide delivery</p>
                    </div>
                    @php
                        $hasSavedAddresses = auth()->check() && isset($addresses) && $addresses->isNotEmpty();
                        $selectedAddressId = $address?->id;
                        $prefill = [
                            'name' => old('name', $address->name ?? auth()->user()?->name ?? ''),
                            'email' => old('email', auth()->user()?->email ?? ''),
                            'phone' => old('phone', $address->phone ?? auth()->user()?->phone ?? ''),
                            'street' => old('street', $address->street ?? ''),
                            'city' => old('city', $address->city ?? ''),
                            'province' => old('province', $address->province ?? ''),
                            'zip' => old('zip', $address->zip ?? ''),
                        ];
                    @endphp
                    <form id="checkout-form" class="space-y-5 p-5 sm:p-8">
                        @include('partials.alerts')
                        <input type="hidden" name="source" value="{{ $source }}">

                        @guest
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-xs">
                                <span class="text-stone-600">Already have an account? Sign in to use your saved shipping address.</span>
                                <a href="{{ route('login') }}" class="font-bold text-[#141413] underline decoration-[#B08D57] underline-offset-4">Sign In</a>
                            </div>
                        @endguest

                        @if ($hasSavedAddresses)
                            <div class="space-y-3" data-saved-addresses>
                                <div class="flex items-center justify-between">
                                    <p class="text-[11px] font-bold tracking-[0.16em] text-[#B08D57] uppercase">Select Saved Address</p>
                                    <a href="{{ route('profile') }}" class="text-xs font-semibold text-stone-500 transition hover:text-[#141413]">Manage Addresses</a>
                                </div>

                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    @foreach ($addresses as $saved)
                                        <label class="group flex cursor-pointer items-start gap-3 rounded-2xl border p-4 transition {{ $selectedAddressId === $saved->id ? 'border-[#141413] bg-[#FAF9F6]' : 'border-stone-200 bg-white hover:border-stone-400' }}">
                                            <input type="radio" name="address_id" value="{{ $saved->id }}" @checked($selectedAddressId === $saved->id) class="mt-1 h-4 w-4 accent-[#141413]">
                                            <div class="min-w-0 flex-1 text-sm">
                                                <div class="flex items-center gap-2">
                                                    <span class="font-semibold text-[#141413]">{{ $saved->name }}</span>
                                                    @if ($saved->is_default)
                                                        <span class="rounded-full bg-[#B08D57]/20 px-2 py-0.5 text-[10px] font-bold tracking-wider text-[#8E6F40] uppercase">Default</span>
                                                    @endif
                                                </div>
                                                <p class="mt-1 text-xs text-stone-600">{{ $saved->street }}</p>
                                                <p class="text-xs text-stone-600">{{ $saved->city }}, {{ $saved->province }} {{ $saved->zip }}</p>
                                                @if ($saved->phone)
                                                    <p class="mt-1 text-[11px] font-medium text-stone-500">{{ $saved->phone }}</p>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>

                                <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-dashed border-stone-300 bg-white px-4 py-3 text-xs font-semibold text-[#141413] transition hover:border-[#B08D57]">
                                    <input type="radio" name="address_id" value="new" class="h-4 w-4 accent-[#141413]">
                                    <span>+ Ship to a different / new address</span>
                                </label>
                            </div>
                        @endif

                        <div id="checkout-manual-fields" class="space-y-4 {{ $hasSavedAddresses ? 'hidden' : '' }}">
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <input name="name" @disabled($hasSavedAddresses) required value="{{ $prefill['name'] }}" placeholder="Full Name" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#B08D57] focus:bg-white">
                                <input type="email" name="email" @disabled($hasSavedAddresses) required value="{{ $prefill['email'] }}" placeholder="Email Address" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#B08D57] focus:bg-white">
                            </div>
                            <input name="phone" @disabled($hasSavedAddresses) required value="{{ $prefill['phone'] }}" placeholder="Phone Number" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#B08D57] focus:bg-white">
                            <input name="street" @disabled($hasSavedAddresses) required value="{{ $prefill['street'] }}" placeholder="Street Address" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#B08D57] focus:bg-white">
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                <input name="city" @disabled($hasSavedAddresses) required value="{{ $prefill['city'] }}" placeholder="City" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#B08D57] focus:bg-white">
                                @include('partials.province-select', [
                                    'selected' => $prefill['province'],
                                    'disabled' => $hasSavedAddresses,
                                    'focusColor' => 'focus:border-[#B08D57]',
                                ])
                                <input name="zip" @disabled($hasSavedAddresses) required value="{{ $prefill['zip'] }}" placeholder="Zip Code" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#B08D57] focus:bg-white">
                            </div>
                            @auth
                                <label class="flex cursor-pointer items-center gap-2.5 pt-1 select-none">
                                    <input type="checkbox" name="save_address" value="1" checked @disabled($hasSavedAddresses) class="h-4 w-4 rounded border-stone-300 accent-[#141413]">
                                    <span class="text-xs font-medium text-stone-600">Save this address to my account for future orders</span>
                                </label>
                            @endauth
                        </div>
                    </form>
                </div>

                <div class="rounded-3xl border border-stone-200/80 bg-white">
                    <div class="rounded-t-3xl border-b border-stone-100 bg-[#141413] px-6 py-5 text-[#FAF9F6]">
                        <h2 class="font-display text-xl font-semibold">Your Order</h2>
                        <p class="mt-1 text-xs text-stone-400">Review your selected pieces</p>
                    </div>
                    <div id="checkout-skeleton" class="hidden space-y-4 p-5 sm:p-8">
                        @for ($i = 0; $i < 2; $i++)
                            <div class="skeleton h-24 rounded-2xl"></div>
                        @endfor
                    </div>
                    <div id="checkout-items" class="space-y-4 p-5 sm:space-y-5 sm:p-8">
                        @include('partials.checkout-items', ['lines' => $lines])
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div class="rounded-3xl border border-stone-200/80 bg-white">
                    <div class="rounded-t-3xl border-b border-stone-100 bg-[#141413] px-6 py-5 text-[#FAF9F6]">
                        <h2 class="font-display text-xl font-semibold">Payment Method</h2>
                    </div>
                    <div class="space-y-3 p-5 sm:p-6">
                        <label class="flex cursor-pointer items-center gap-3.5 rounded-2xl border border-[#141413] bg-[#FAF9F6] p-4">
                            <input type="radio" name="payment" value="cash-on-delivery" checked class="h-4 w-4 accent-[#141413]">
                            <span class="text-sm font-semibold text-[#141413]">Cash on Delivery</span>
                        </label>
                        <!-- <label class="flex cursor-pointer items-center gap-3.5 rounded-2xl border border-stone-200 bg-white p-4 transition hover:border-stone-400">
                            <input type="radio" name="payment" value="jazzcash" class="h-4 w-4 accent-[#141413]">
                            <span class="text-sm font-semibold text-[#141413]">JazzCash</span>
                        </label>
                        <label class="flex cursor-pointer items-center gap-3.5 rounded-2xl border border-stone-200 bg-white p-4 transition hover:border-stone-400">
                            <input type="radio" name="payment" value="easypaisa" class="h-4 w-4 accent-[#141413]">
                            <span class="text-sm font-semibold text-[#141413]">EasyPaisa</span>
                        </label> -->
                    </div>
                </div>

                <div class="rounded-3xl border border-stone-200/80 bg-white">
                    <div class="rounded-t-3xl border-b border-stone-100 bg-[#141413] px-6 py-5 text-[#FAF9F6]">
                        <h2 class="font-display text-xl font-semibold">Order Summary</h2>
                    </div>
                    <div class="space-y-4 p-5 sm:p-6">
                        <div class="flex justify-between text-sm"><span class="text-stone-500">Subtotal</span><span id="checkout-subtotal" class="font-semibold text-[#141413]">₨{{ number_format($subtotal) }}</span></div>
                        <div class="flex justify-between text-sm"><span class="text-stone-500">Shipping Fee</span><span id="checkout-shipping" class="font-semibold text-[#141413]">{{ $shipping === 0 ? 'Free' : '₨'.number_format($shipping) }}</span></div>
                        <div class="flex justify-between border-t border-stone-200 pt-4 text-xl font-bold">
                            <span class="text-[#141413]">Total</span>
                            <span id="checkout-total" class="text-[#141413]">₨{{ number_format($subtotal + $shipping) }}</span>
                        </div>
                        @include('partials.recaptcha')
                        <button type="button" id="place-order" class="mt-2 w-full rounded-full bg-[#B08D57] py-4 text-xs font-bold tracking-[0.16em] text-[#141413] uppercase transition hover:bg-[#c4a068] disabled:cursor-not-allowed disabled:opacity-50" @disabled(count($lines) === 0)>
                            Place Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="order-success" class="fixed inset-0 z-[80] hidden items-center justify-center bg-[#141413]/50 p-4">
    <div class="w-full max-w-md rounded-3xl bg-white p-8 text-center shadow-2xl">
        <p class="text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Order confirmed</p>
        <h2 class="mt-2 font-display text-3xl font-semibold text-[#141413]">Thank you</h2>
        <p class="mt-3 text-sm text-stone-500">Your order number is</p>
        <p id="order-id" class="mt-1 text-lg font-bold tracking-wide text-[#141413]"></p>
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a id="order-detail-link" href="{{ route('orders.index') }}" class="hidden rounded-full bg-[#B08D57] px-6 py-3 text-xs font-semibold tracking-[0.14em] text-[#141413] uppercase transition hover:bg-[#c4a068]">View Order Details</a>
            <a href="{{ route('products.index') }}" class="inline-flex rounded-full bg-[#141413] px-6 py-3 text-xs font-semibold tracking-[0.14em] text-[#FAF9F6] uppercase transition hover:bg-[#2A2927]">Continue shopping</a>
        </div>
    </div>
</div>
@endsection

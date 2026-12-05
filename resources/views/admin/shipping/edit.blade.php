@extends('layouts.admin')

@section('title', 'Shipping Charges')
@section('heading', 'Shipping Charges')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <form method="POST" action="{{ route('admin.shipping.update') }}" class="space-y-5 rounded-3xl border border-stone-200/80 bg-white p-6 lg:col-span-7">
        @csrf
        @method('PUT')

        <div>
            <h2 class="font-display text-xl font-semibold text-[#141413]">Storefront Delivery Pricing</h2>
            <p class="mt-1 text-sm text-stone-500">Control the standard shipping fee and free-shipping order threshold shown across cart and checkout.</p>
        </div>

        <label class="block text-sm font-medium text-[#141413]">Standard Shipping Fee (PKR)
            <input
                type="number"
                name="shipping_fee"
                value="{{ old('shipping_fee', $shippingFee) }}"
                min="0"
                max="100000"
                required
                class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5"
            >
            <span class="mt-1 block text-xs text-stone-500">Set to 0 to offer free nationwide shipping on all orders.</span>
        </label>

        <label class="block text-sm font-medium text-[#141413]">Free Shipping Threshold (PKR)
            <input
                type="number"
                name="free_shipping_threshold"
                value="{{ old('free_shipping_threshold', $freeShippingThreshold) }}"
                min="0"
                max="1000000"
                required
                class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5"
            >
            <span class="mt-1 block text-xs text-stone-500">Orders equal to or above this subtotal get free shipping. Set to 0 to always charge the flat shipping fee.</span>
        </label>

        <div class="pt-2">
            <button type="submit" class="rounded-full bg-[#141413] px-6 py-3 text-xs font-semibold tracking-wider text-white uppercase transition hover:bg-[#B08D57] hover:text-[#141413]">
                Save shipping settings
            </button>
        </div>
    </form>

    <aside class="rounded-3xl border border-stone-200/80 bg-white p-6 lg:col-span-5">
        <p class="text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Live Storefront Rule</p>
        <h3 class="mt-1 font-display text-xl font-semibold text-[#141413]">Current Checkout Summary</h3>

        <div class="mt-5 space-y-3 rounded-2xl border border-stone-200/80 bg-[#FAF9F6] p-4 text-sm">
            <div class="flex items-center justify-between">
                <span class="text-stone-500">Standard Delivery Fee</span>
                <span class="font-semibold text-[#141413]">{{ $shippingFee === 0 ? 'Free' : '₨'.number_format($shippingFee) }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-stone-500">Free Shipping Over</span>
                <span class="font-semibold text-[#141413]">
                    @if ($shippingFee === 0)
                        All Orders
                    @elseif ($freeShippingThreshold > 0)
                        ₨{{ number_format($freeShippingThreshold) }}
                    @else
                        Disabled (Flat Fee)
                    @endif
                </span>
            </div>
        </div>

        <p class="mt-4 text-xs leading-relaxed text-stone-500">
            Changes take effect immediately on the Cart, Checkout, Shipping Info page, and default store announcement bar.
        </p>
    </aside>
</div>
@endsection

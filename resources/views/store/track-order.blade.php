@extends('layouts.store')

@section('title', 'Track Order — Revecart')
@section('meta_description', 'Track your Revecart order status in real time using your Order ID.')

@section('content')
<div class="min-h-screen bg-[#FAF9F6] py-12 sm:py-16">
    <div class="site-container">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-[11px] font-bold tracking-[0.22em] text-[#B08D57] uppercase">Order Lookup</p>
            <h1 class="mt-2 font-display text-3xl font-bold text-[#141413] sm:text-4xl">Track Your Order</h1>
            <p class="mt-2 text-sm text-stone-500">Enter your Order ID (for example, <span class="font-semibold text-[#141413]">RC-DBP2OHHV</span>) to see live status updates.</p>
        </div>

        <form method="GET" action="{{ route('orders.track') }}" class="mx-auto mt-8 flex max-w-3xl flex-col gap-3 rounded-3xl border border-stone-200/80 bg-white p-4 shadow-sm sm:flex-row sm:p-5">
            <input
                type="text"
                name="order_number"
                value="{{ $orderNumber }}"
                required
                placeholder="Enter your Order ID (e.g. RC-DBP2OHHV)"
                class="flex-1 rounded-2xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm font-medium text-[#141413] uppercase outline-none transition focus:border-[#B08D57] focus:bg-white"
            >
            <button type="submit" class="rounded-2xl bg-[#141413] px-7 py-3 text-xs font-bold tracking-[0.14em] text-white uppercase transition hover:bg-[#B08D57]">
                Track Order
            </button>
        </form>

        @if ($searched && ! $order)
            <div class="mx-auto mt-8 max-w-3xl rounded-3xl border border-rose-200 bg-rose-50 p-6 text-center">
                <p class="text-sm font-semibold text-rose-800">No order found for "{{ $orderNumber }}".</p>
                <p class="mt-1 text-xs text-rose-600">Please double-check your Order ID from your confirmation email and try again.</p>
            </div>
        @endif

        @if ($order)
            @php
                $steps = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'shipped' => 'Shipped', 'delivered' => 'Delivered'];
                $stepKeys = array_keys($steps);
                $currentIndex = array_search($order->status, $stepKeys, true);
                $isCancelled = $order->status === 'cancelled';
            @endphp

            <div class="mx-auto mt-8 max-w-3xl space-y-6 rounded-3xl border border-stone-200/80 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-stone-100 pb-5">
                    <div>
                        <p class="text-xs font-semibold tracking-wider text-stone-400 uppercase">Order ID</p>
                        <p class="mt-0.5 font-display text-2xl font-bold text-[#141413]">{{ $order->order_number }}</p>
                        <p class="mt-1 text-xs text-stone-500">Placed on {{ $order->created_at?->format('d M Y, h:i A') }}</p>
                    </div>
                    <span class="rounded-full px-4 py-1.5 text-xs font-bold tracking-wider uppercase {{ $isCancelled ? 'bg-rose-100 text-rose-800' : 'bg-[#141413] text-white' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                @if (! $isCancelled)
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($steps as $key => $label)
                            @php
                                $idx = array_search($key, $stepKeys, true);
                                $done = $currentIndex !== false && $idx <= $currentIndex;
                            @endphp
                            <div class="rounded-2xl border px-3.5 py-3 text-center transition {{ $done ? 'border-[#B08D57] bg-[#FAF8F4]' : 'border-stone-200 bg-white opacity-55' }}">
                                <div class="mx-auto mb-1.5 flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold {{ $done ? 'bg-[#B08D57] text-white' : 'bg-stone-200 text-stone-500' }}">
                                    {{ $idx + 1 }}
                                </div>
                                <p class="text-xs font-semibold {{ $done ? 'text-[#141413]' : 'text-stone-500' }}">{{ $label }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="space-y-3 border-t border-stone-100 pt-5">
                    <p class="text-xs font-bold tracking-wider text-stone-400 uppercase">Order Items</p>
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between gap-4 border-b border-stone-100 pb-3 text-sm last:border-b-0 last:pb-0">
                            <div>
                                <p class="font-semibold text-[#141413]">{{ $item->product_name }}</p>
                                <p class="text-xs text-stone-500">
                                    Qty: {{ $item->quantity }}
                                    @if ($item->size) · {{ $item->size }} @endif
                                    @if ($item->color) · {{ $item->color }} @endif
                                </p>
                            </div>
                            <p class="font-semibold text-[#141413]">₨{{ number_format($item->line_total ?? ($item->unit_price * $item->quantity)) }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 gap-4 border-t border-stone-100 pt-5 text-sm sm:grid-cols-2">
                    <div class="rounded-2xl bg-[#FAF9F6] p-4">
                        <p class="text-xs font-bold tracking-wider text-stone-400 uppercase">Delivery Destination</p>
                        <p class="mt-1.5 font-semibold text-[#141413]">{{ $order->customer_name }}</p>
                        <p class="text-xs text-stone-600">{{ $order->city }}, {{ $order->province }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#FAF9F6] p-4 space-y-1">
                        <div class="flex justify-between text-xs text-stone-500"><span>Payment</span><span class="font-medium text-[#141413]">{{ ucwords(str_replace('-', ' ', $order->payment_method)) }} ({{ ucfirst($order->payment_status) }})</span></div>
                        <div class="flex justify-between text-xs text-stone-500"><span>Subtotal</span><span>₨{{ number_format($order->subtotal) }}</span></div>
                        <div class="flex justify-between text-xs text-stone-500"><span>Shipping</span><span>{{ ($order->shipping_fee ?? $order->shipping ?? 0) === 0 ? 'Free' : '₨'.number_format($order->shipping_fee ?? $order->shipping ?? 0) }}</span></div>
                        <div class="flex justify-between border-t border-stone-200 pt-1.5 font-bold text-[#141413]"><span>Total</span><span>₨{{ number_format($order->total) }}</span></div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

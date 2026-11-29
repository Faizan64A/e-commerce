@extends('layouts.store')

@section('whatsapp_message', 'Assalam-o-Alaikum Revecart! I need help with my order: '.$order->order_number)

@section('title', 'Order '.$order->order_number.' — RUHZA')

@section('content')
<div class="min-h-screen bg-[#FAF9F6] font-catalog">
    @include('partials.account-nav', ['user' => $user, 'activeTab' => 'orders'])

    @php
        $steps = ['pending' => 'Order Placed', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered'];
        $stepKeys = array_keys($steps);
        $currentIdx = array_search($order->status, $stepKeys, true);
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 transition hover:text-[#141413]">
                    &larr; Back to My Orders
                </a>
                <h2 class="mt-2 font-display text-2xl font-semibold text-[#141413] sm:text-3xl">
                    Order {{ $order->order_number }}
                </h2>
                <p class="mt-1 text-xs text-stone-500">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
            </div>

            <span class="rounded-full border border-stone-200 bg-white px-4 py-1.5 text-xs font-bold tracking-wider text-[#141413] uppercase">
                Status: {{ $order->status }}
            </span>
        </div>

        {{-- Order Status Stepper --}}
        <div class="mb-8 rounded-3xl border border-stone-200/80 bg-white p-6">
            @if ($order->status === 'cancelled')
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-semibold text-rose-700">
                    This order was cancelled. Please contact support if you have any questions.
                </div>
            @else
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    @foreach ($stepKeys as $idx => $key)
                        @php $done = $currentIdx !== false && $idx <= $currentIdx; @endphp
                        <div class="flex items-center gap-3 rounded-2xl border p-3.5 {{ $done ? 'border-[#B08D57] bg-[#FAF9F6]' : 'border-stone-100 bg-white opacity-60' }}">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $done ? 'bg-[#141413] text-[#FAF9F6]' : 'bg-stone-200 text-stone-500' }}">
                                {{ $idx + 1 }}
                            </span>
                            <div>
                                <p class="text-xs font-bold text-[#141413]">{{ $steps[$key] }}</p>
                                <p class="text-[11px] text-stone-500">{{ $done ? 'Completed / Active' : 'Upcoming' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            {{-- Items List --}}
            <div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white lg:col-span-2">
                <div class="border-b border-stone-100 px-6 py-5">
                    <h3 class="font-display text-xl font-semibold text-[#141413]">Items in Your Order ({{ $order->items->count() }})</h3>
                </div>

                <div class="divide-y divide-stone-100 p-6">
                    @foreach ($order->items as $item)
                        @php $thumb = $item->product?->images->first()?->url; @endphp
                        <div class="flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">
                            <div class="flex items-center gap-4">
                                @if ($thumb)
                                    <img src="{{ $thumb }}" alt="{{ $item->product_name }}" class="h-20 w-16 rounded-2xl object-cover">
                                @else
                                    <div class="flex h-20 w-16 items-center justify-center rounded-2xl bg-[#F3F1EC] font-display text-lg font-bold text-stone-500">R</div>
                                @endif
                                <div>
                                    @if ($item->product?->slug)
                                        <a href="{{ route('products.show', $item->product->slug) }}" class="font-semibold text-[#141413] transition hover:text-[#B08D57]">
                                            {{ $item->product_name }}
                                        </a>
                                    @else
                                        <p class="font-semibold text-[#141413]">{{ $item->product_name }}</p>
                                    @endif
                                    <p class="mt-1 text-xs text-stone-500">
                                        @if ($item->size) Size: {{ $item->size }} @endif
                                        @if ($item->color) · Color: {{ $item->color }} @endif
                                    </p>
                                    <p class="mt-0.5 text-xs text-stone-500">
                                        Qty: {{ $item->quantity }} &times; ₨{{ number_format($item->unit_price) }}
                                    </p>
                                </div>
                            </div>

                            <p class="text-sm font-bold text-[#141413]">₨{{ number_format($item->line_total) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Shipping & Payment Summary --}}
            <div class="space-y-6">
                <div class="rounded-3xl border border-stone-200/80 bg-white p-6">
                    <p class="text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Delivery Details</p>
                    <h3 class="mt-1 font-display text-lg font-semibold text-[#141413]">Shipping Address</h3>
                    <div class="mt-4 space-y-1 text-sm text-stone-600">
                        <p class="font-semibold text-[#141413]">{{ $order->customer_name }}</p>
                        <p>{{ $order->street }}</p>
                        <p>{{ $order->city }}, {{ $order->province }} {{ $order->zip }}</p>
                        @if ($order->phone)
                            <p class="pt-1 text-xs text-stone-500">Phone: {{ $order->phone }}</p>
                        @endif
                        <p class="text-xs text-stone-500">Email: {{ $order->email }}</p>
                    </div>
                </div>

                <div class="rounded-3xl border border-stone-200/80 bg-white p-6">
                    <p class="text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Payment</p>
                    <h3 class="mt-1 font-display text-lg font-semibold text-[#141413]">Order Summary</h3>

                    <div class="mt-4 space-y-2.5 text-sm">
                        <div class="flex justify-between text-stone-600">
                            <span>Payment Method</span>
                            <span class="font-semibold text-[#141413] uppercase">{{ str_replace('-', ' ', $order->payment_method) }}</span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Payment Status</span>
                            <span class="font-semibold text-[#141413] uppercase">{{ $order->payment_status }}</span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Subtotal</span>
                            <span class="font-semibold text-[#141413]">₨{{ number_format($order->subtotal) }}</span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Shipping Fee</span>
                            <span class="font-semibold text-[#141413]">{{ $order->shipping_fee === 0 ? 'Free' : '₨'.number_format($order->shipping_fee) }}</span>
                        </div>
                        <div class="flex justify-between border-t border-stone-200 pt-3 text-lg font-bold text-[#141413]">
                            <span>Total</span>
                            <span>₨{{ number_format($order->total) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.store')

@section('title', 'My Orders — RUHZA')

@section('content')
<div class="min-h-screen bg-[#FAF9F6] font-catalog">
    @include('partials.account-nav', ['user' => $user, 'activeTab' => 'orders'])

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
        <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Order History</p>
                <h2 class="mt-1 font-display text-2xl font-semibold text-[#141413] sm:text-3xl">All Placed Orders</h2>
            </div>
            <p class="text-sm text-stone-500">Track status, review items, and view delivery details for every order.</p>
        </div>

        <div class="space-y-4">
            @forelse ($orders as $order)
                @php
                    $statusStyles = match ($order->status) {
                        'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'shipped' => 'bg-sky-50 text-sky-700 border-sky-200',
                        'processing' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                        default => 'bg-[#F3F1EC] text-[#141413] border-stone-200',
                    };
                @endphp
                <div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white transition hover:border-[#B08D57]/60">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-stone-100 px-6 py-4">
                        <div class="flex flex-wrap items-center gap-4 text-sm">
                            <div>
                                <p class="text-[10px] font-bold tracking-wider text-stone-400 uppercase">Order Number</p>
                                <p class="font-bold text-[#141413]">{{ $order->order_number }}</p>
                            </div>
                            <div class="hidden h-7 w-px bg-stone-200 sm:block"></div>
                            <div>
                                <p class="text-[10px] font-bold tracking-wider text-stone-400 uppercase">Placed On</p>
                                <p class="font-medium text-stone-700">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                            </div>
                            <div class="hidden h-7 w-px bg-stone-200 sm:block"></div>
                            <div>
                                <p class="text-[10px] font-bold tracking-wider text-stone-400 uppercase">Deliver To</p>
                                <p class="font-medium text-stone-700">{{ $order->city }}, {{ $order->province }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="rounded-full border px-3 py-1 text-[11px] font-bold tracking-wider uppercase {{ $statusStyles }}">
                                {{ $order->status }}
                            </span>
                            <a href="{{ route('orders.show', $order) }}" class="rounded-full bg-[#141413] px-4 py-2 text-xs font-semibold tracking-wider text-[#FAF9F6] uppercase transition hover:bg-[#2A2927]">
                                View Details
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between gap-4 px-6 py-5 sm:flex-row sm:items-center">
                        <div class="flex flex-wrap items-center gap-3">
                            @foreach ($order->items->take(3) as $item)
                                @php
                                    $thumb = $item->product?->images->first()?->url;
                                @endphp
                                <div class="flex items-center gap-3 rounded-2xl border border-stone-100 bg-[#FAF9F6] p-2 pr-3.5">
                                    @if ($thumb)
                                        <img src="{{ $thumb }}" alt="{{ $item->product_name }}" class="h-12 w-10 rounded-xl object-cover">
                                    @else
                                        <div class="flex h-12 w-10 items-center justify-center rounded-xl bg-stone-200 text-xs font-bold text-stone-500">R</div>
                                    @endif
                                    <div class="text-xs">
                                        <p class="font-semibold text-[#141413]">{{ $item->product_name }}</p>
                                        <p class="text-stone-500">{{ $item->size }} · {{ $item->color }} &times; {{ $item->quantity }}</p>
                                    </div>
                                </div>
                            @endforeach
                            @if ($order->items->count() > 3)
                                <span class="text-xs font-semibold text-stone-500">+{{ $order->items->count() - 3 }} more</span>
                            @endif
                        </div>

                        <div class="text-left sm:text-right">
                            <p class="text-[11px] font-bold tracking-wider text-stone-400 uppercase">Total ({{ str_replace('-', ' ', $order->payment_method) }})</p>
                            <p class="mt-0.5 font-display text-xl font-semibold text-[#141413]">₨{{ number_format($order->total) }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-3xl border border-stone-200 bg-white px-6 py-16 text-center">
                    <p class="font-display text-2xl font-semibold text-[#141413]">No orders yet</p>
                    <p class="mt-2 text-sm text-stone-500">Once you place an order, you can track and inspect all details right here.</p>
                    <a href="{{ route('products.index') }}" class="mt-6 inline-flex rounded-full bg-[#B08D57] px-7 py-3 text-xs font-bold tracking-[0.14em] text-[#141413] uppercase transition hover:bg-[#c4a068]">
                        Start Shopping
                    </a>
                </div>
            @endforelse
        </div>

        @if ($orders->hasPages())
            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

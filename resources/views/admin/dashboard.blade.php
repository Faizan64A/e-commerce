@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<form method="POST" action="{{ route('admin.announcement.update') }}" class="mb-6 rounded-3xl border border-stone-200/80 bg-white p-5">
    @csrf
    @method('PUT')
    <label class="block text-sm" for="announcement">Store announcement
        <input id="announcement" name="announcement" value="{{ old('announcement', $announcement) }}" maxlength="180" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5" placeholder="Leave empty to hide the bar">
    </label>
    <button type="submit" class="mt-3 rounded-full bg-[#141413] px-5 py-2.5 text-xs font-semibold tracking-wider text-white uppercase">Save bar</button>
</form>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ([
        ['Orders today', $ordersToday],
        ['Pending', $pendingOrders],
        ['Revenue', '₨'.number_format($revenue)],
        ['Products', $productCount],
        ['Low stock', $lowStock],
        ['Customers', $customers],
    ] as [$label, $value])
        <div class="rounded-3xl border border-stone-200/80 bg-white p-5">
            <p class="text-[11px] font-bold tracking-[0.16em] text-stone-400 uppercase">{{ $label }}</p>
            <p class="mt-2 font-display text-3xl font-semibold">{{ $value }}</p>
        </div>
    @endforeach
</div>

<div class="mt-8 grid gap-6 xl:grid-cols-5">
    <section class="rounded-3xl border border-stone-200/80 bg-white p-5 xl:col-span-3">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-display text-xl font-semibold">Recent orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold tracking-wider text-[#B08D57] uppercase">View all</a>
        </div>
        <div class="divide-y divide-stone-100">
            @forelse ($recentOrders as $order)
                <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center justify-between gap-3 py-3 text-sm hover:text-[#B08D57]">
                    <span>
                        <span class="font-semibold text-[#141413]">{{ $order->order_number }}</span>
                        <span class="block text-xs text-stone-500">{{ $order->customer_name }}</span>
                    </span>
                    <span class="text-right">
                        <span class="block font-semibold">₨{{ number_format($order->total) }}</span>
                        <span class="text-xs uppercase text-stone-400">{{ $order->status }}</span>
                    </span>
                </a>
            @empty
                <p class="py-6 text-sm text-stone-500">No orders yet.</p>
            @endforelse
        </div>
    </section>
    <section class="rounded-3xl border border-stone-200/80 bg-white p-5 xl:col-span-2">
        <h2 class="mb-4 font-display text-xl font-semibold">Low stock</h2>
        <div class="space-y-3">
            @forelse ($lowStockItems as $variant)
                <div class="flex items-center justify-between gap-3 text-sm">
                    <span>
                        <span class="font-medium">{{ $variant->product?->name }}</span>
                        <span class="block text-xs text-stone-500">{{ $variant->size }} / {{ $variant->color }}</span>
                    </span>
                    <span class="rounded-full bg-rose-50 px-2.5 py-1 text-xs font-bold text-rose-700">{{ $variant->stock }}</span>
                </div>
            @empty
                <p class="text-sm text-stone-500">Every variant has stock.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection

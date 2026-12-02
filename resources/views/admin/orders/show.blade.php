@extends('layouts.admin')

@section('title', $order->order_number)
@section('heading', $order->order_number)

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-end gap-3">
    <a href="{{ route('admin.orders.invoice', ['order' => $order, 'print' => 1]) }}" target="_blank" class="inline-flex items-center gap-2 rounded-full border border-stone-300 bg-white px-4 py-2 text-xs font-semibold text-[#141413] transition hover:border-[#141413]">
        Print Invoice
    </a>
    <a href="{{ route('admin.orders.invoice', ['order' => $order, 'download' => 1]) }}" class="inline-flex items-center gap-2 rounded-full bg-[#141413] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#B08D57]">
        Download Invoice
    </a>
</div>
<div class="grid gap-6 lg:grid-cols-3">
    <section class="space-y-4 rounded-3xl border border-stone-200/80 bg-white p-6 lg:col-span-2">
        @foreach ($order->items as $item)
            <div class="flex items-start justify-between gap-4 border-b border-stone-100 pb-4">
                <div>
                    <p class="font-semibold">{{ $item->product_name }}</p>
                    <p class="text-sm text-stone-500">{{ $item->size }} / {{ $item->color }} · {{ $item->sku }}</p>
                    @if ($item->supplier)
                        <a href="{{ route('admin.suppliers.show', $item->supplier) }}" class="mt-1 inline-block text-xs font-semibold text-[#B08D57]">{{ $item->supplier->shop_name }}</a>
                    @endif
                </div>
                <p class="text-sm font-semibold">{{ $item->quantity }} × ₨{{ number_format($item->unit_price) }}</p>
            </div>
        @endforeach
        <div class="space-y-1 text-sm">
            <div class="flex justify-between"><span>Subtotal</span><span>₨{{ number_format($order->subtotal) }}</span></div>
            <div class="flex justify-between"><span>Shipping</span><span>{{ $order->shipping_fee === 0 ? 'Free' : '₨'.number_format($order->shipping_fee) }}</span></div>
            <div class="flex justify-between text-lg font-bold"><span>Total</span><span>₨{{ number_format($order->total) }}</span></div>
        </div>
    </section>
    <div class="space-y-6">
        <section class="rounded-3xl border border-stone-200/80 bg-white p-6 text-sm">
            <h2 class="font-display text-xl font-semibold">Delivery</h2>
            <p class="mt-3 font-semibold">{{ $order->customer_name }}</p>
            <p class="text-stone-600">{{ $order->email }}</p>
            <p class="text-stone-600">{{ $order->phone }}</p>
            <p class="mt-2 text-stone-600">{{ $order->street }}, {{ $order->city }}, {{ $order->province }} {{ $order->zip }}</p>
            <p class="mt-3 text-xs tracking-wider text-stone-400 uppercase">{{ str_replace('-', ' ', $order->payment_method) }}</p>
        </section>
        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="space-y-3 rounded-3xl border border-stone-200/80 bg-white p-6">
            @csrf
            @method('PUT')
            <label class="block text-sm">Order status
                <select name="status" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
                    @foreach (['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm">Payment
                <select name="payment_status" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
                    @foreach (['pending', 'paid', 'refunded'] as $status)
                        <option value="{{ $status }}" @selected($order->payment_status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>
            <button class="w-full rounded-full bg-[#141413] py-3 text-xs font-semibold tracking-wider text-white uppercase">Update order</button>
            <p class="text-xs text-stone-500">Cancelling returns the variant stock once.</p>
        </form>
    </div>
</div>

@php
    $suppliers = $order->items->map(fn ($item) => $item->supplier)->filter()->unique('id')->values();
@endphp
<section class="mt-6 rounded-3xl border border-stone-200/80 bg-white p-6">
    <h2 class="font-display text-xl font-semibold">Suppliers</h2>
    @if ($suppliers->isEmpty())
        <p class="mt-3 text-sm text-stone-500">No supplier is attached to these items.</p>
    @else
        <div class="mt-4 grid gap-4 lg:grid-cols-2">
            @foreach ($suppliers as $supplier)
                @php
                    $supplierItems = $order->items->where('supplier_id', $supplier->id);
                @endphp
                <article class="rounded-2xl border border-stone-100 bg-[#FAF9F6] p-5 text-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <a href="{{ route('admin.suppliers.show', $supplier) }}" class="font-display text-lg font-semibold text-[#141413] hover:text-[#B08D57]">{{ $supplier->shop_name }}</a>
                            <p class="text-stone-500">{{ $supplier->name }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-[11px] font-semibold tracking-wider uppercase {{ $supplier->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-200 text-stone-500' }}">{{ $supplier->is_active ? 'Active' : 'Inactive' }}</span>
                    </div>
                    <dl class="mt-4 space-y-2">
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-400">Phone</dt>
                            <dd class="font-semibold">{{ $supplier->phone ?: '—' }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-400">Email</dt>
                            <dd>{{ $supplier->email ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-stone-400">Address</dt>
                            <dd class="mt-1 text-stone-700">{{ $supplier->contact_address }}@if ($supplier->city), {{ $supplier->city }}@endif</dd>
                        </div>
                    </dl>
                    <p class="mt-4 text-[11px] font-semibold tracking-wider text-stone-400 uppercase">In this order</p>
                    <ul class="mt-2 space-y-1 text-stone-700">
                        @foreach ($supplierItems as $supplierItem)
                            <li>{{ $supplierItem->product_name }} · {{ $supplierItem->quantity }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection

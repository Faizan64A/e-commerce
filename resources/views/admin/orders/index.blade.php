@extends('layouts.admin')

@section('title', 'Orders')
@section('heading', 'Orders')

@php
    $statusTones = [
        'pending' => 'bg-amber-50 text-amber-800',
        'confirmed' => 'bg-sky-50 text-sky-800',
        'shipped' => 'bg-indigo-50 text-indigo-800',
        'delivered' => 'bg-emerald-50 text-emerald-800',
        'cancelled' => 'bg-rose-50 text-rose-800',
    ];
    $paymentTones = [
        'pending' => 'bg-stone-100 text-stone-600',
        'paid' => 'bg-emerald-50 text-emerald-800',
        'refunded' => 'bg-violet-50 text-violet-800',
    ];
@endphp

@section('content')
<form method="GET" class="mb-5 flex flex-col gap-2 sm:flex-row">
    @if ($status !== '')
        <input type="hidden" name="status" value="{{ $status }}">
    @endif
    @if ($payment !== '')
        <input type="hidden" name="payment" value="{{ $payment }}">
    @endif
    <input type="search" name="q" value="{{ $search }}" placeholder="Order number, name, email, or phone" class="w-full rounded-full border border-stone-200 bg-white px-4 py-2.5 text-sm sm:max-w-md">
    <button type="submit" class="rounded-full border border-stone-300 bg-white px-4 py-2.5 text-xs font-semibold tracking-wider uppercase">Search</button>
</form>

<div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-6">
    <a href="{{ route('admin.orders.index', array_filter(['q' => $search, 'payment' => $payment])) }}" class="rounded-3xl border bg-white p-4 {{ $status === '' ? 'border-[#141413]' : 'border-stone-200/80' }}">
        <p class="text-[11px] font-bold tracking-[0.16em] text-stone-400 uppercase">All</p>
        <p class="mt-2 font-display text-3xl font-semibold">{{ $matchedCount }}</p>
    </a>
    @foreach ($statuses as $option)
        <a href="{{ route('admin.orders.index', array_filter(['q' => $search, 'status' => $option, 'payment' => $payment])) }}" class="rounded-3xl border bg-white p-4 {{ $status === $option ? 'border-[#141413]' : 'border-stone-200/80' }}">
            <p class="text-[11px] font-bold tracking-[0.16em] text-stone-400 uppercase">{{ ucfirst($option) }}</p>
            <p class="mt-2 font-display text-3xl font-semibold">{{ (int) ($statusCounts[$option] ?? 0) }}</p>
        </a>
    @endforeach
</div>

<div class="mt-4 flex flex-wrap items-center gap-2">
    <a href="{{ route('admin.orders.index', array_filter(['q' => $search, 'status' => $status])) }}" class="rounded-full px-3 py-1.5 text-xs font-semibold uppercase {{ $payment === '' ? 'bg-[#141413] text-white' : 'bg-white text-stone-600' }}">Any payment</a>
    @foreach ($payments as $option)
        <a href="{{ route('admin.orders.index', array_filter(['q' => $search, 'status' => $status, 'payment' => $option])) }}" class="rounded-full px-3 py-1.5 text-xs font-semibold uppercase {{ $payment === $option ? 'bg-[#141413] text-white' : 'bg-white text-stone-600' }}">
            {{ $option }} · {{ (int) ($paymentCounts[$option] ?? 0) }}
        </a>
    @endforeach
    <span class="ml-auto text-sm text-stone-500">{{ $filteredCount }} shown · ₨{{ number_format($revenue) }} active revenue</span>
</div>

<div class="mt-5 overflow-hidden rounded-3xl border border-stone-200/80 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-[#FAF9F6] text-[11px] tracking-wider text-stone-500 uppercase">
            <tr>
                <th class="px-5 py-3 font-semibold">Order</th>
                <th class="px-5 py-3 font-semibold">Customer</th>
                <th class="px-5 py-3 font-semibold">Total</th>
                <th class="px-5 py-3 font-semibold">Status</th>
                <th class="px-5 py-3 font-semibold">Payment</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse ($orders as $order)
                <tr>
                    <td class="px-5 py-4">
                        <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold hover:text-[#B08D57]">{{ $order->order_number }}</a>
                        <p class="text-xs text-stone-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </td>
                    <td class="px-5 py-4">
                        {{ $order->customer_name }}
                        <span class="block text-xs text-stone-500">{{ $order->email }} · {{ $order->user_id ? 'Account' : 'Guest' }}</span>
                    </td>
                    <td class="px-5 py-4">₨{{ number_format($order->total) }}</td>
                    <td class="px-5 py-4">
                        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold tracking-wider uppercase {{ $statusTones[$order->status] ?? 'bg-stone-100 text-stone-600' }}">{{ $order->status }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold tracking-wider uppercase {{ $paymentTones[$order->payment_status] ?? 'bg-stone-100 text-stone-600' }}">{{ $order->payment_status }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-stone-500">No orders match this search.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $orders->links() }}</div>
@endsection

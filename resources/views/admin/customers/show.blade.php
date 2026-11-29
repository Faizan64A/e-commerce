@extends('layouts.admin')

@section('title', $customer->name)
@section('heading', $customer->name)

@section('content')
<div class="grid gap-6 lg:grid-cols-3">
    <section class="rounded-3xl border border-stone-200/80 bg-white p-6 text-sm">
        <p>{{ $customer->email }}</p>
        <p class="text-stone-500">{{ $customer->phone ?: 'No phone' }}</p>
        <p class="mt-2 text-xs text-stone-400">Joined {{ $customer->created_at->format('d M Y') }}</p>
        @foreach ($customer->addresses as $address)
            <p class="mt-4 text-stone-600">{{ $address->street }}, {{ $address->city }}, {{ $address->province }}</p>
        @endforeach
    </section>
    <section class="rounded-3xl border border-stone-200/80 bg-white p-6 lg:col-span-2">
        <h2 class="mb-4 font-display text-xl font-semibold">Orders</h2>
        @forelse ($customer->orders as $order)
            <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center justify-between border-b border-stone-100 py-3 text-sm hover:text-[#B08D57]">
                <span>{{ $order->order_number }} · {{ $order->status }}</span>
                <span>₨{{ number_format($order->total) }}</span>
            </a>
        @empty
            <p class="text-sm text-stone-500">This customer has not ordered yet.</p>
        @endforelse
    </section>
</div>
@endsection

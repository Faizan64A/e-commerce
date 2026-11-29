@extends('layouts.store')

@section('title', 'My Account — RUHZA')

@section('content')
<div class="min-h-screen bg-[#FAF9F6] font-catalog">
    @include('partials.account-nav', ['user' => $user, 'activeTab' => 'profile'])

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
        <div class="mb-6">
            @include('partials.alerts')
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Left Column: Personal Info & Recent Orders --}}
            <div class="space-y-8 lg:col-span-5">
                <div class="rounded-3xl border border-stone-200/80 bg-white">
                    <div class="border-b border-stone-100 px-6 py-5">
                        <p class="text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Personal Info</p>
                        <h2 class="mt-1 font-display text-xl font-semibold text-[#141413]">Account Details</h2>
                    </div>
                    <form id="profile-form" method="POST" action="{{ route('profile.update') }}" class="space-y-4 p-6">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Full Name</label>
                            <input name="name" required value="{{ old('name', $user->name) }}" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#141413] focus:bg-white">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Email Address</label>
                            <input type="email" name="email" required value="{{ old('email', $user->email) }}" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#141413] focus:bg-white">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Phone Number</label>
                            <input type="tel" name="phone" required value="{{ old('phone', $user->phone) }}" placeholder="03XX-XXXXXXX" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#141413] focus:bg-white">
                        </div>
                        <button type="submit" class="w-full rounded-full bg-[#141413] py-3.5 text-xs font-bold tracking-[0.16em] text-[#FAF9F6] uppercase transition hover:bg-[#2A2927]">
                            Save Details
                        </button>
                    </form>
                </div>

                {{-- Recent Orders Summary --}}
                <div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white">
                    <div class="flex items-center justify-between border-b border-stone-100 px-6 py-5">
                        <div>
                            <p class="text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Order History</p>
                            <h2 class="mt-1 font-display text-xl font-semibold text-[#141413]">Recent Orders ({{ $ordersCount }})</h2>
                        </div>
                        <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-[#B08D57] transition hover:text-[#141413]">View All &rarr;</a>
                    </div>
                    <div class="divide-y divide-stone-100 p-6">
                        @forelse ($orders as $order)
                            <div class="py-3.5 first:pt-0 last:pb-0">
                                <div class="flex items-center justify-between gap-2">
                                    <a href="{{ route('orders.show', $order) }}" class="text-sm font-bold text-[#141413] transition hover:text-[#B08D57]">
                                        {{ $order->order_number }}
                                    </a>
                                    <span class="rounded-full bg-[#F3F1EC] px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-[#141413] uppercase">{{ $order->status }}</span>
                                </div>
                                <div class="mt-1 flex items-center justify-between text-xs text-stone-500">
                                    <span>{{ $order->created_at->format('d M Y') }} · {{ $order->items->count() }} {{ Str::plural('item', $order->items->count()) }}</span>
                                    <span class="font-semibold text-[#141413]">₨{{ number_format($order->total) }}</span>
                                </div>
                                <a href="{{ route('orders.show', $order) }}" class="mt-2 inline-block text-xs font-semibold text-[#B08D57] hover:underline">
                                    View Order Details &rarr;
                                </a>
                            </div>
                        @empty
                            <p class="text-sm text-stone-500">You have not placed an order yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Right Column: Saved Shipping Addresses + Add New Address --}}
            <div class="space-y-8 lg:col-span-7">
                <div class="rounded-3xl border border-stone-200/80 bg-white">
                    <div class="border-b border-stone-100 px-6 py-5">
                        <p class="text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Express Checkout Ready</p>
                        <h2 class="mt-1 font-display text-xl font-semibold text-[#141413]">Saved Shipping Addresses</h2>
                        <p class="mt-1 text-xs text-stone-500">Your default address is automatically selected at checkout so you don&apos;t have to re-enter it.</p>
                    </div>

                    <div class="p-6">
                        @if ($addresses->isNotEmpty())
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                @foreach ($addresses as $saved)
                                    <div class="flex flex-col justify-between rounded-2xl border p-5 transition {{ $saved->is_default ? 'border-[#B08D57] bg-[#FAF9F6]' : 'border-stone-200 bg-white' }}">
                                        <div>
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="font-semibold text-[#141413]">{{ $saved->name }}</p>
                                                @if ($saved->is_default)
                                                    <span class="rounded-full bg-[#B08D57] px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-[#141413] uppercase">Default</span>
                                                @endif
                                            </div>
                                            <p class="mt-2 text-sm text-stone-600">{{ $saved->street }}</p>
                                            <p class="text-sm text-stone-600">{{ $saved->city }}, {{ $saved->province }} {{ $saved->zip }}</p>
                                            @if ($saved->phone)
                                                <p class="mt-1.5 text-xs font-medium text-stone-500">{{ $saved->phone }}</p>
                                            @endif
                                        </div>

                                        <div class="mt-4 flex items-center gap-3 border-t border-stone-200/70 pt-3">
                                            @unless ($saved->is_default)
                                                <form method="POST" action="{{ route('profile.addresses.default', $saved) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-xs font-semibold text-[#141413] underline decoration-[#B08D57] underline-offset-4 transition hover:text-[#B08D57]">
                                                        Set as Default
                                                    </button>
                                                </form>
                                            @endunless

                                            <form method="POST" action="{{ route('profile.addresses.destroy', $saved) }}" class="ml-auto">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-rose-600 transition hover:text-rose-800">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-2xl border border-dashed border-stone-200 bg-[#FAF9F6] p-6 text-center">
                                <p class="text-sm font-medium text-stone-700">No saved addresses yet.</p>
                                <p class="mt-1 text-xs text-stone-500">Add an address below for faster one-click checkout.</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Add New Address Form --}}
                <div class="rounded-3xl border border-stone-200/80 bg-white">
                    <div class="border-b border-stone-100 px-6 py-5">
                        <p class="text-[11px] font-bold tracking-[0.2em] text-[#B08D57] uppercase">Address Book</p>
                        <h2 class="mt-1 font-display text-xl font-semibold text-[#141413]">Add New Address</h2>
                    </div>

                    <form method="POST" action="{{ route('profile.addresses.store') }}" class="space-y-4 p-6">
                        @csrf
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Recipient Name</label>
                                <input name="name" required value="{{ old('name', $user->name) }}" placeholder="Full Name" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#141413] focus:bg-white">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Phone Number</label>
                                <input name="phone" required value="{{ old('phone', $user->phone) }}" placeholder="03XX-XXXXXXX" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#141413] focus:bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Street Address</label>
                            <input name="street" required value="{{ old('street') }}" placeholder="House #, Street, Sector / Area" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#141413] focus:bg-white">
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">City</label>
                                <input name="city" required value="{{ old('city') }}" placeholder="Lahore" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#141413] focus:bg-white">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Province</label>
                                @include('partials.province-select', [
                                    'selected' => old('province'),
                                    'disabled' => false,
                                    'focusColor' => 'focus:border-[#141413]',
                                ])
                            </div>
                            <div>
                                <label class="mb-1.5 block text-[11px] font-bold tracking-[0.14em] text-[#141413] uppercase">Postal / Zip Code</label>
                                <input name="zip" required value="{{ old('zip') }}" placeholder="54000" class="w-full rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-sm text-[#141413] outline-none transition focus:border-[#141413] focus:bg-white">
                            </div>
                        </div>

                        <label class="flex cursor-pointer items-center gap-2.5 pt-1 select-none">
                            <input type="checkbox" name="is_default" value="1" checked class="h-4 w-4 rounded border-stone-300 accent-[#141413]">
                            <span class="text-xs font-medium text-stone-700">Set as default shipping address</span>
                        </label>

                        <button type="submit" class="rounded-full bg-[#B08D57] px-7 py-3.5 text-xs font-bold tracking-[0.16em] text-[#141413] uppercase transition hover:bg-[#c4a068]">
                            Save Address
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

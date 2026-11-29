@extends('layouts.admin')

@section('title', 'Customers')
@section('heading', 'Customers')

@section('content')
<div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-[#FAF9F6] text-[11px] tracking-wider text-stone-500 uppercase">
            <tr>
                <th class="px-5 py-3 font-semibold">Name</th>
                <th class="px-5 py-3 font-semibold">Email</th>
                <th class="px-5 py-3 font-semibold">Orders</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse ($customers as $customer)
                <tr>
                    <td class="px-5 py-4 font-semibold"><a href="{{ route('admin.customers.show', $customer) }}" class="hover:text-[#B08D57]">{{ $customer->name }}</a></td>
                    <td class="px-5 py-4">{{ $customer->email }}</td>
                    <td class="px-5 py-4">{{ $customer->orders_count }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-5 py-8 text-stone-500">No customer accounts yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $customers->links() }}</div>
@endsection

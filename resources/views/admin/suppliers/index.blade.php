@extends('layouts.admin')

@section('title', 'Suppliers')
@section('heading', 'Suppliers')

@section('content')
<div class="mb-5 flex justify-end">
    <a href="{{ route('admin.suppliers.create') }}" class="rounded-full bg-[#141413] px-5 py-2.5 text-xs font-semibold tracking-wider text-white uppercase">New supplier</a>
</div>
<div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-[#FAF9F6] text-[11px] tracking-wider text-stone-500 uppercase">
            <tr>
                <th class="px-5 py-3 font-semibold">Shop</th>
                <th class="px-5 py-3 font-semibold">Contact</th>
                <th class="px-5 py-3 font-semibold">Products</th>
                <th class="px-5 py-3 font-semibold"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @foreach ($suppliers as $supplier)
                <tr>
                    <td class="px-5 py-4">
                        <p class="font-semibold">{{ $supplier->shop_name }}</p>
                        <p class="text-xs text-stone-500">{{ $supplier->name }} · {{ $supplier->city }}</p>
                    </td>
                    <td class="px-5 py-4 text-stone-600">{{ $supplier->phone ?: $supplier->email }}</td>
                    <td class="px-5 py-4">{{ $supplier->products_count }}</td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('admin.suppliers.show', $supplier) }}" class="font-semibold text-stone-700">View</a>
                        <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="ml-3 font-semibold text-[#B08D57]">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $suppliers->links() }}</div>
@endsection

@extends('layouts.admin')

@section('title', 'Products')
@section('heading', 'Products')

@section('content')
<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <form method="GET" class="flex gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Search products" class="rounded-full border border-stone-200 bg-white px-4 py-2.5 text-sm">
        <button class="rounded-full border border-stone-300 px-4 py-2.5 text-xs font-semibold tracking-wider uppercase">Search</button>
    </form>
    <a href="{{ route('admin.products.create') }}" class="rounded-full bg-[#141413] px-5 py-2.5 text-center text-xs font-semibold tracking-wider text-white uppercase">New product</a>
</div>
<div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-[#FAF9F6] text-[11px] tracking-wider text-stone-500 uppercase">
            <tr>
                <th class="px-5 py-3 font-semibold">Product</th>
                <th class="px-5 py-3 font-semibold">Supplier</th>
                <th class="px-5 py-3 font-semibold">Category</th>
                <th class="px-5 py-3 font-semibold">Stock</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody data-product-grid class="divide-y divide-stone-100">
            @include('admin.products.rows', ['products' => $products])
            @if ($products->hasMorePages())
                <tr data-infinite-scroll data-next="{{ $products->nextPageUrl() }}">
                    <td colspan="5" class="px-5 py-6 text-center"><span data-infinite-status class="infinite-spinner"></span></td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection

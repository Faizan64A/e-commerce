@extends('layouts.admin')

@section('title', $supplier->shop_name)
@section('heading', $supplier->shop_name)

@section('content')
<div class="mb-6 flex justify-end">
    <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="inline-flex items-center rounded-full bg-[#141413] px-4 py-2 text-xs font-semibold tracking-wider text-white uppercase">Edit supplier</a>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    <section class="rounded-3xl border border-stone-200/80 bg-white p-6 text-sm">
        <span class="rounded-full px-3 py-1 text-[11px] font-semibold tracking-wider uppercase {{ $supplier->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500' }}">{{ $supplier->is_active ? 'Active' : 'Inactive' }}</span>
        <dl class="mt-4 space-y-3">
            <div>
                <dt class="text-[11px] tracking-wider text-stone-400 uppercase">Contact</dt>
                <dd class="mt-1 font-semibold">{{ $supplier->name }}</dd>
            </div>
            <div>
                <dt class="text-[11px] tracking-wider text-stone-400 uppercase">Phone</dt>
                <dd class="mt-1">{{ $supplier->phone ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-[11px] tracking-wider text-stone-400 uppercase">Email</dt>
                <dd class="mt-1">{{ $supplier->email ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-[11px] tracking-wider text-stone-400 uppercase">Address</dt>
                <dd class="mt-1 text-stone-600">{{ $supplier->contact_address }}@if ($supplier->city), {{ $supplier->city }}@endif</dd>
            </div>
            <div>
                <dt class="text-[11px] tracking-wider text-stone-400 uppercase">Products</dt>
                <dd class="mt-1 font-semibold">{{ $products->total() }}</dd>
            </div>
        </dl>
        @if ($supplier->notes)
            <h2 class="mt-6 font-display text-lg font-semibold">Notes</h2>
            <p class="mt-2 whitespace-pre-line text-stone-600">{{ $supplier->notes }}</p>
        @endif
    </section>

    <section class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white lg:col-span-2">
        <div class="border-b border-stone-100 px-6 py-4">
            <h2 class="font-display text-xl font-semibold">Products</h2>
        </div>
        <table class="min-w-full text-left text-sm">
            <thead class="bg-[#FAF9F6] text-[11px] tracking-wider text-stone-500 uppercase">
                <tr>
                    <th class="px-5 py-3 font-semibold">Product</th>
                    <th class="px-5 py-3 font-semibold">Category</th>
                    <th class="px-5 py-3 font-semibold">Stock</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($products as $product)
                    <tr>
                        <td class="px-5 py-4">
                            <p class="font-semibold">{{ $product->name }}</p>
                            <p class="text-xs text-stone-500">₨{{ number_format($product->price) }}{{ $product->is_active ? '' : ' · hidden' }}</p>
                        </td>
                        <td class="px-5 py-4">{{ $product->category?->name }}<span class="block text-xs text-stone-500">{{ $product->subcategory?->name }}</span></td>
                        <td class="px-5 py-4">{{ (int) $product->variants_sum_stock }}</td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('admin.products.show', $product) }}" class="font-semibold text-[#B08D57]">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-6 text-stone-500">This supplier has no products yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if ($products->hasPages())
            <div class="border-t border-stone-100 px-5 py-4">{{ $products->links() }}</div>
        @endif
    </section>
</div>
@endsection

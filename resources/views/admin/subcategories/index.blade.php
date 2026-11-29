@extends('layouts.admin')

@section('title', 'Subcategories')
@section('heading', 'Subcategories')

@section('content')
<div class="mb-5 flex justify-end">
    <a href="{{ route('admin.subcategories.create') }}" class="rounded-full bg-[#141413] px-5 py-2.5 text-xs font-semibold tracking-wider text-white uppercase">New subcategory</a>
</div>
<div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-[#FAF9F6] text-[11px] tracking-wider text-stone-500 uppercase">
            <tr>
                <th class="px-5 py-3 font-semibold">Name</th>
                <th class="px-5 py-3 font-semibold">Category</th>
                <th class="px-5 py-3 font-semibold">Products</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @foreach ($subcategories as $subcategory)
                <tr>
                    <td class="px-5 py-4">
                        <p class="font-semibold">{{ $subcategory->name }}</p>
                        <p class="text-xs text-stone-500">{{ $subcategory->slug }}</p>
                    </td>
                    <td class="px-5 py-4">{{ $subcategory->category?->name }}</td>
                    <td class="px-5 py-4">{{ $subcategory->products_count }}</td>
                    <td class="px-5 py-4 text-right"><a href="{{ route('admin.subcategories.edit', $subcategory) }}" class="font-semibold text-[#B08D57]">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $subcategories->links() }}</div>
@endsection

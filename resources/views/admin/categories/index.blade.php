@extends('layouts.admin')

@section('title', 'Categories')
@section('heading', 'Categories')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-stone-500">Homepage Shop by Category: {{ $homeSlotsUsed }}/5 shown</p>
    <a href="{{ route('admin.categories.create') }}" class="rounded-full bg-[#141413] px-5 py-2.5 text-xs font-semibold tracking-wider text-white uppercase">New category</a>
</div>
<div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-[#FAF9F6] text-[11px] tracking-wider text-stone-500 uppercase">
            <tr>
                <th class="px-5 py-3 font-semibold">Name</th>
                <th class="px-5 py-3 font-semibold">Homepage</th>
                <th class="px-5 py-3 font-semibold">Subcategories</th>
                <th class="px-5 py-3 font-semibold">Products</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @foreach ($categories as $category)
                <tr>
                    <td class="px-5 py-4">
                        <p class="font-semibold">{{ $category->name }}</p>
                        <p class="text-xs text-stone-500">{{ $category->slug }}</p>
                    </td>
                    <td class="px-5 py-4 text-xs">
                        @if ($category->show_on_home)
                            <span class="rounded-full bg-[#B08D57]/15 px-2 py-1 font-semibold text-[#8E6F40]">Yes · {{ $category->home_sort_order }}</span>
                        @else
                            <span class="text-stone-400">No</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">{{ $category->subcategories_count }}</td>
                    <td class="px-5 py-4">{{ $category->products_count }}</td>
                    <td class="px-5 py-4 text-right"><a href="{{ route('admin.categories.edit', $category) }}" class="font-semibold text-[#B08D57]">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $categories->links() }}</div>
@endsection

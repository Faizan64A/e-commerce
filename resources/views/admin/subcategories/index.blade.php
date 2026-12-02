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
                        <div class="flex items-center gap-3">
                            @if ($subcategory->image)
                                <img src="{{ $subcategory->image }}" alt="{{ $subcategory->name }}" class="h-10 w-10 shrink-0 rounded-full border border-stone-200 object-cover">
                            @else
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-stone-200 bg-stone-100 text-xs font-semibold text-stone-500 uppercase">{{ \Illuminate\Support\Str::substr($subcategory->name, 0, 2) }}</span>
                            @endif
                            <div>
                                <p class="font-semibold">{{ $subcategory->name }}</p>
                                <p class="text-xs text-stone-500">{{ $subcategory->slug }}</p>
                            </div>
                        </div>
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

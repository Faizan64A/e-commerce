@extends('layouts.admin')

@section('title', 'Promo Banners')
@section('heading', 'Promo Banners')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-stone-500">Manage promotional banners shown on the home page between or after category sections.</p>
    <a href="{{ route('admin.banners.create') }}" class="rounded-full bg-[#141413] px-5 py-2.5 text-xs font-semibold tracking-wider text-white uppercase">New banner</a>
</div>
<div class="overflow-hidden rounded-3xl border border-stone-200/80 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-[#FAF9F6] text-[11px] tracking-wider text-stone-500 uppercase">
            <tr>
                <th class="px-5 py-3 font-semibold">Banner</th>
                <th class="px-5 py-3 font-semibold">Placement</th>
                <th class="px-5 py-3 font-semibold">Order</th>
                <th class="px-5 py-3 font-semibold">Status</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse ($banners as $banner)
                <tr>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            @if ($banner->image)
                                <img src="{{ $banner->image }}" alt="{{ $banner->title }}" class="h-12 w-20 rounded-xl border border-stone-200 object-cover">
                            @else
                                <div class="flex h-12 w-20 items-center justify-center rounded-xl bg-[#141413] text-[10px] font-semibold tracking-wider text-[#D4B483] uppercase">Promo</div>
                            @endif
                            <div>
                                <p class="font-semibold">{{ $banner->title }}</p>
                                @if ($banner->badge)
                                    <p class="text-xs text-stone-500">{{ $banner->badge }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-xs text-stone-600">
                        <p class="font-medium">{{ $placements[$banner->placement] ?? $banner->placement }}</p>
                        @if ($banner->category)
                            <p class="text-stone-400">After: {{ $banner->category->name }}</p>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-stone-600">{{ $banner->sort_order }}</td>
                    <td class="px-5 py-4">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $banner->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500' }}">
                            {{ $banner->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('admin.banners.edit', $banner) }}" class="font-semibold text-[#B08D57]">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-10 text-center text-stone-500">No promotional banners yet. Create one to feature deals on the home page.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $banners->links() }}</div>
@endsection

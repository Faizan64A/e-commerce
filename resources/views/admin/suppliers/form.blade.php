@extends('layouts.admin')

@section('title', $supplier->exists ? 'Edit supplier' : 'New supplier')
@section('heading', $supplier->exists ? 'Edit supplier' : 'New supplier')

@section('content')
@if ($supplier->exists)
    <div class="mb-5 flex max-w-3xl justify-end">
        <a href="{{ route('admin.suppliers.show', $supplier) }}" class="rounded-full border border-stone-300 bg-white px-4 py-2 text-xs font-semibold tracking-wider text-[#141413] uppercase">View supplier</a>
    </div>
@endif
<form method="POST" action="{{ $supplier->exists ? route('admin.suppliers.update', $supplier) : route('admin.suppliers.store') }}" class="max-w-3xl space-y-4 rounded-3xl border border-stone-200/80 bg-white p-6">
    @csrf
    @if ($supplier->exists) @method('PUT') @endif
    <div class="grid gap-4 sm:grid-cols-2">
        <label class="block text-sm">Name
            <input name="name" value="{{ old('name', $supplier->name) }}" required class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
        <label class="block text-sm">Shop name
            <input name="shop_name" value="{{ old('shop_name', $supplier->shop_name) }}" required class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
        <label class="block text-sm">Phone
            <input name="phone" value="{{ old('phone', $supplier->phone) }}" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
        <label class="block text-sm">Email
            <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
        <label class="block text-sm sm:col-span-2">Contact address
            <input name="contact_address" value="{{ old('contact_address', $supplier->contact_address) }}" required class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
        <label class="block text-sm">City
            <input name="city" value="{{ old('city', $supplier->city) }}" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
        </label>
        <label class="flex items-end gap-2 text-sm font-semibold">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" @checked(filter_var(old('is_active', $supplier->is_active), FILTER_VALIDATE_BOOLEAN)) class="rounded"> Active
        </label>
        <label class="block text-sm sm:col-span-2">Notes
            <textarea name="notes" rows="4" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">{{ old('notes', $supplier->notes) }}</textarea>
        </label>
    </div>
    <div class="flex items-center justify-between">
        <button type="submit" class="rounded-full bg-[#141413] px-6 py-3 text-xs font-semibold tracking-wider text-white uppercase">Save supplier</button>
        @if ($supplier->exists)
            <button type="submit" form="delete-supplier" class="text-sm font-semibold text-rose-600" onclick="return confirm('Delete this supplier?')">Delete</button>
        @endif
    </div>
</form>
@if ($supplier->exists)
    <form id="delete-supplier" method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" class="hidden">@csrf @method('DELETE')</form>
@endif
@endsection

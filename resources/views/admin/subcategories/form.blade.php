@extends('layouts.admin')

@section('title', $subcategory->exists ? 'Edit subcategory' : 'New subcategory')
@section('heading', $subcategory->exists ? 'Edit subcategory' : 'New subcategory')

@section('content')
<form method="POST" action="{{ $subcategory->exists ? route('admin.subcategories.update', $subcategory) : route('admin.subcategories.store') }}" class="max-w-2xl space-y-4 rounded-3xl border border-stone-200/80 bg-white p-6">
    @csrf
    @if ($subcategory->exists) @method('PUT') @endif
    <label class="block text-sm">Category
        <select name="category_id" required class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $subcategory->category_id) === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm">Name
        <input name="name" value="{{ old('name', $subcategory->name) }}" required class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
    </label>
    <label class="block text-sm">Slug
        <input name="slug" value="{{ old('slug', $subcategory->slug) }}" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
    </label>
    <label class="block text-sm">Sort order
        <input type="number" name="sort_order" value="{{ old('sort_order', $subcategory->sort_order) }}" min="0" class="mt-1.5 w-full rounded-xl border border-stone-200 px-3 py-2.5">
    </label>
    <label class="flex items-center gap-2 text-sm font-semibold">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(filter_var(old('is_active', $subcategory->is_active), FILTER_VALIDATE_BOOLEAN))> Active
    </label>
    <div class="flex items-center justify-between">
        <button type="submit" class="rounded-full bg-[#141413] px-6 py-3 text-xs font-semibold tracking-wider text-white uppercase">Save subcategory</button>
        @if ($subcategory->exists)
            <button type="submit" form="delete-subcategory" class="text-sm font-semibold text-rose-600" onclick="return confirm('Delete this subcategory?')">Delete</button>
        @endif
    </div>
</form>
@if ($subcategory->exists)
    <form id="delete-subcategory" method="POST" action="{{ route('admin.subcategories.destroy', $subcategory) }}" class="hidden">@csrf @method('DELETE')</form>
@endif
@endsection
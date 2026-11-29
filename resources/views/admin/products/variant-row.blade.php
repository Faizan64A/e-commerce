<div class="grid gap-3 rounded-2xl border border-stone-200 p-3 md:grid-cols-6">
    <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $row['id'] ?? '' }}">
    <label class="text-xs">Size
        <input name="variants[{{ $index }}][size]" value="{{ $row['size'] ?? '' }}" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm">
    </label>
    <label class="text-xs">Color
        <input name="variants[{{ $index }}][color]" value="{{ $row['color'] ?? '' }}" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm">
    </label>
    <label class="text-xs">SKU
        <input name="variants[{{ $index }}][sku]" value="{{ $row['sku'] ?? '' }}" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm">
    </label>
    <label class="text-xs">Price override
        <input type="number" name="variants[{{ $index }}][price]" value="{{ $row['price'] ?? '' }}" min="0" class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm">
    </label>
    <label class="text-xs">Stock
        <input type="number" name="variants[{{ $index }}][stock]" value="{{ $row['stock'] ?? 0 }}" min="0" required class="mt-1 w-full rounded-xl border border-stone-200 px-3 py-2 text-sm">
    </label>
    <label class="flex items-end gap-2 pb-2 text-xs font-semibold">
        <input type="hidden" name="variants[{{ $index }}][is_active]" value="0">
        <input type="checkbox" name="variants[{{ $index }}][is_active]" value="1" @checked(filter_var($row['is_active'] ?? '1', FILTER_VALIDATE_BOOLEAN))> Active
    </label>
</div>

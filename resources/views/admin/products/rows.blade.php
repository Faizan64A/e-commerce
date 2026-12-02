@foreach ($products as $product)
    <tr>
        <td class="px-5 py-4">
            <p class="font-semibold">{{ $product->name }}</p>
            <p class="text-xs text-stone-500">₨{{ number_format($product->price) }}{{ $product->is_active ? '' : ' · hidden' }}</p>
        </td>
        <td class="px-5 py-4">{{ $product->supplier?->shop_name }}</td>
        <td class="px-5 py-4">{{ $product->category?->name }}<span class="block text-xs text-stone-500">{{ $product->subcategory?->name }}</span></td>
        <td class="px-5 py-4">{{ (int) $product->variants_sum_stock }}</td>
        <td class="px-5 py-4 text-right">
            <a href="{{ route('admin.products.show', $product) }}" class="font-semibold text-stone-700">View</a>
            <a href="{{ route('admin.products.edit', $product) }}" class="ml-3 font-semibold text-[#B08D57]">Edit</a>
        </td>
    </tr>
@endforeach

@foreach ($lines as $line)
    <div class="flex items-start gap-3 border-b border-stone-100 py-4 sm:items-center sm:gap-4">
        <img src="{{ $line['image'] }}" alt="{{ $line['name'] }}" class="h-20 w-20 shrink-0 rounded-xl object-cover sm:h-24 sm:w-24">
        <div class="min-w-0 flex-1">
            <h4 class="truncate text-sm font-semibold text-[#141413] sm:text-lg">{{ $line['name'] }}</h4>
            <p class="mt-0.5 text-xs text-stone-500">{{ $line['size'] }} / {{ $line['color'] }}</p>
            <a href="{{ route('products.show', $line['product_slug'] ?? $line['product_id']) }}" class="text-xs font-medium text-[#B08D57]">View</a>
            <p class="mt-1 text-sm font-bold text-[#141413]">₨{{ number_format($line['price']) }}</p>
            <div class="mt-2 flex items-center justify-between gap-3">
                <div class="flex items-center overflow-hidden rounded-full border border-stone-200">
                    <button type="button" class="h-8 w-8 text-[#141413]" data-qty-change="{{ $line['id'] }}" data-delta="-1" data-quantity="{{ $line['quantity'] }}" data-stock="{{ $line['stock'] }}" aria-label="Decrease quantity">−</button>
                    <span class="w-8 text-center text-sm">{{ $line['quantity'] }}</span>
                    <button type="button" class="h-8 w-8 text-[#141413]" data-qty-change="{{ $line['id'] }}" data-delta="1" data-quantity="{{ $line['quantity'] }}" data-stock="{{ $line['stock'] }}" aria-label="Increase quantity">+</button>
                </div>
                <button type="button" class="text-sm font-semibold text-rose-600" data-remove-item="{{ $line['id'] }}">Remove</button>
            </div>
        </div>
    </div>
@endforeach

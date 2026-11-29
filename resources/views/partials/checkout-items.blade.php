@forelse ($lines as $line)
    <div class="flex items-center gap-3 rounded-2xl bg-[#FAF9F6] p-3 sm:gap-6 sm:p-4">
        <img src="{{ $line['image'] }}" alt="{{ $line['name'] }}" class="h-16 w-16 shrink-0 rounded-xl object-cover sm:h-20 sm:w-20">
        <div class="min-w-0 flex-1">
            <h3 class="truncate text-sm font-bold text-[#141413] sm:text-lg">{{ $line['name'] }}</h3>
            <p class="text-xs text-stone-500 sm:text-sm">{{ $line['size'] }} / {{ $line['color'] }} · Qty {{ $line['quantity'] }}</p>
        </div>
        <p class="shrink-0 text-base font-bold text-[#141413] sm:text-2xl">₨{{ number_format($line['price'] * $line['quantity']) }}</p>
    </div>
@empty
    <p class="text-center text-sm text-stone-500">No items in the bag.</p>
@endforelse

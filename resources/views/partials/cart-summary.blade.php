@php
    $shipping = \App\Support\Pricing::shipping($subtotal);
    $freeThreshold = \App\Support\Pricing::freeShippingThreshold();
    $total = $subtotal + $shipping;
@endphp

@foreach ($lines as $line)
    <div class="flex items-center justify-between gap-3 border-b border-stone-100 pb-2">
        <span class="min-w-0 truncate font-medium">{{ $line['name'] }} × {{ $line['quantity'] }}</span>
        <span class="shrink-0">₨{{ number_format($line['price'] * $line['quantity']) }}</span>
    </div>
@endforeach

<div class="flex justify-between text-sm">
    <span class="text-stone-500">Subtotal</span>
    <span>₨{{ number_format($subtotal) }}</span>
</div>
<div class="flex justify-between text-sm">
    <span class="text-stone-500">Shipping</span>
    <span>{{ $shipping === 0 ? 'Free' : '₨'.number_format($shipping) }}</span>
</div>
@if ($subtotal > 0 && $shipping > 0 && $freeThreshold > $subtotal)
    <p class="text-xs text-stone-500">Add ₨{{ number_format($freeThreshold - $subtotal) }} more for complimentary shipping.</p>
@endif
<div class="flex justify-between border-t border-stone-200 pt-4 text-xl font-bold text-[#141413]">
    <span>Total</span>
    <span>₨{{ number_format($total) }}</span>
</div>

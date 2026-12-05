@if ($eventType === 'placed')
Thank you, {{ $order->customer_name }}. Your Revecart order is confirmed.
@else
Your Revecart order {{ $order->order_number }} is now {{ $order->status }}.
@endif

Order: {{ $order->order_number }}
Status: {{ ucfirst($order->status) }}
Payment: {{ ucwords(str_replace('-', ' ', $order->payment_method)) }} ({{ ucfirst($order->payment_status) }})

Items:
@foreach ($order->items as $item)
- {{ $item->product_name }} x{{ $item->quantity }}{{ $item->size ? ' / '.$item->size : '' }}{{ $item->color ? ' / '.$item->color : '' }} — ₨{{ number_format($item->line_total) }}
@endforeach

Subtotal: ₨{{ number_format($order->subtotal) }}
Shipping: {{ $order->shipping_fee === 0 ? 'Free' : '₨'.number_format($order->shipping_fee) }}
Total: ₨{{ number_format($order->total) }}

Delivery address:
{{ $order->customer_name }}
{{ $order->street }}
{{ $order->city }}, {{ $order->province }} {{ $order->zip }}
{{ $order->phone }}

{{ $orderUrl ? 'View order: '.$orderUrl : 'Track order: '.$trackUrl }}

Need help? support@revecart.com or WhatsApp +92 308 4290520.

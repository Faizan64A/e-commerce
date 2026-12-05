<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $eventType === 'placed' ? 'Order Confirmation' : 'Order Status Update' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#F3F1EC;font-family:Georgia,'Times New Roman',Times,serif;color:#141413;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F3F1EC;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;">
                    <tr>
                        <td style="padding:0 8px 18px;text-align:center;">
                            <a href="{{ $storeUrl }}" style="text-decoration:none;color:#141413;">
                                <div style="font-family:Georgia,serif;font-size:22px;font-weight:700;letter-spacing:0.18em;text-transform:uppercase;">Revecart</div>
                                <div style="margin-top:4px;font-family:Arial,Helvetica,sans-serif;font-size:11px;letter-spacing:0.22em;color:#B08D57;text-transform:uppercase;">Curated Store</div>
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FFFFFF;border:1px solid #E7E2D8;border-radius:18px;overflow:hidden;">
                                <tr>
                                    <td style="background-color:#141413;padding:32px 28px;text-align:center;">
                                        <div style="display:inline-block;margin-bottom:12px;padding:6px 12px;border:1px solid rgba(176,141,87,0.45);border-radius:999px;font-family:Arial,Helvetica,sans-serif;font-size:10px;font-weight:700;letter-spacing:0.18em;color:#E5C99B;text-transform:uppercase;">
                                            {{ $eventType === 'placed' ? 'Order confirmed' : 'Status update' }}
                                        </div>
                                        <h1 style="margin:0;font-family:Georgia,serif;font-size:28px;line-height:1.25;color:#FAF9F6;">
                                            @if ($eventType === 'placed')
                                                Thank you, {{ $order->customer_name }}.
                                            @else
                                                Your order is now {{ strtolower($order->status) }}.
                                            @endif
                                        </h1>
                                        <p style="margin:12px 0 0;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.6;color:#C9C4B8;">
                                            @if ($eventType === 'placed')
                                                We have received your order and will start preparing it for delivery across Pakistan.
                                            @else
                                                Here is the latest update for order {{ $order->order_number }}.
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:24px 28px 8px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FAF9F6;border:1px solid #EDE8DE;border-radius:14px;">
                                            <tr>
                                                <td style="padding:16px 18px;width:33%;">
                                                    <div style="font-family:Arial,Helvetica,sans-serif;font-size:10px;font-weight:700;letter-spacing:0.14em;color:#8E6F40;text-transform:uppercase;">Order</div>
                                                    <div style="margin-top:6px;font-family:Arial,Helvetica,sans-serif;font-size:14px;font-weight:700;color:#141413;">{{ $order->order_number }}</div>
                                                </td>
                                                <td style="padding:16px 18px;width:33%;border-left:1px solid #EDE8DE;">
                                                    <div style="font-family:Arial,Helvetica,sans-serif;font-size:10px;font-weight:700;letter-spacing:0.14em;color:#8E6F40;text-transform:uppercase;">Status</div>
                                                    <div style="margin-top:6px;font-family:Arial,Helvetica,sans-serif;font-size:14px;font-weight:700;color:#141413;">{{ ucfirst($order->status) }}</div>
                                                </td>
                                                <td style="padding:16px 18px;width:33%;border-left:1px solid #EDE8DE;">
                                                    <div style="font-family:Arial,Helvetica,sans-serif;font-size:10px;font-weight:700;letter-spacing:0.14em;color:#8E6F40;text-transform:uppercase;">Payment</div>
                                                    <div style="margin-top:6px;font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:700;color:#141413;">{{ ucwords(str_replace('-', ' ', $order->payment_method)) }}</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:20px 28px 8px;">
                                        <div style="font-family:Arial,Helvetica,sans-serif;font-size:11px;font-weight:700;letter-spacing:0.16em;color:#8E6F40;text-transform:uppercase;">Items in this order</div>
                                    </td>
                                </tr>
                                @foreach ($order->items as $item)
                                    @php
                                        $thumb = $item->product?->images->first()?->url;
                                        if (is_string($thumb) && $thumb !== '' && ! str_starts_with($thumb, 'http')) {
                                            $thumb = url($thumb);
                                        }
                                    @endphp
                                    <tr>
                                        <td style="padding:0 28px;">
                                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-bottom:1px solid #EFECE6;">
                                                <tr>
                                                    @if ($thumb)
                                                        <td width="64" valign="top" style="padding:14px 12px 14px 0;">
                                                            <img src="{{ $thumb }}" alt="{{ $item->product_name }}" width="56" height="70" style="display:block;width:56px;height:70px;border-radius:10px;object-fit:cover;background-color:#F3F1EC;">
                                                        </td>
                                                    @endif
                                                    <td valign="top" style="padding:14px 0;">
                                                        <div style="font-family:Arial,Helvetica,sans-serif;font-size:14px;font-weight:700;color:#141413;">{{ $item->product_name }}</div>
                                                        <div style="margin-top:4px;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#6E6A61;">
                                                            Qty {{ $item->quantity }}
                                                            @if ($item->size) · Size {{ $item->size }} @endif
                                                            @if ($item->color) · {{ $item->color }} @endif
                                                        </div>
                                                    </td>
                                                    <td valign="top" align="right" style="padding:14px 0;white-space:nowrap;font-family:Arial,Helvetica,sans-serif;font-size:14px;font-weight:700;color:#141413;">
                                                        ₨{{ number_format($item->line_total) }}
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td style="padding:18px 28px 8px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="padding:4px 0;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#6E6A61;">Subtotal</td>
                                                <td align="right" style="padding:4px 0;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#141413;">₨{{ number_format($order->subtotal) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:4px 0;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#6E6A61;">Shipping</td>
                                                <td align="right" style="padding:4px 0;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#141413;">{{ $order->shipping_fee === 0 ? 'Free' : '₨'.number_format($order->shipping_fee) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:12px 0 0;border-top:1px solid #E7E2D8;font-family:Georgia,serif;font-size:18px;font-weight:700;color:#141413;">Total</td>
                                                <td align="right" style="padding:12px 0 0;border-top:1px solid #E7E2D8;font-family:Georgia,serif;font-size:18px;font-weight:700;color:#141413;">₨{{ number_format($order->total) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 28px 8px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FAF9F6;border-radius:14px;">
                                            <tr>
                                                <td style="padding:18px;">
                                                    <div style="font-family:Arial,Helvetica,sans-serif;font-size:11px;font-weight:700;letter-spacing:0.16em;color:#8E6F40;text-transform:uppercase;">Delivery address</div>
                                                    <div style="margin-top:8px;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.7;color:#141413;">
                                                        {{ $order->customer_name }}<br>
                                                        {{ $order->street }}<br>
                                                        {{ $order->city }}, {{ $order->province }} {{ $order->zip }}<br>
                                                        {{ $order->phone }}
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding:20px 28px 32px;">
                                        <a href="{{ $orderUrl ?: $trackUrl }}" style="display:inline-block;padding:13px 26px;background-color:#B08D57;color:#141413;text-decoration:none;border-radius:999px;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;">
                                            {{ $orderUrl ? 'View order details' : 'Track this order' }}
                                        </a>
                                        <p style="margin:14px 0 0;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.6;color:#6E6A61;">
                                            Cash on delivery · Nationwide shipping across Pakistan
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:22px 12px 8px;text-align:center;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.7;color:#6E6A61;">
                            Need help? Write to
                            <a href="mailto:support@revecart.com" style="color:#8E6F40;text-decoration:none;">support@revecart.com</a>
                            or WhatsApp +92 308 4290520.<br>
                            &copy; {{ date('Y') }} Revecart. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

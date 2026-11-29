<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $eventType === 'placed' ? 'Order Confirmation' : 'Order Status Update' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#F5F3EE;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#141413;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F5F3EE;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background-color:#FFFFFF;border-radius:16px;overflow:hidden;border:1px solid #E7E2D8;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color:#141413;padding:28px 32px;text-align:center;">
                            <div style="font-size:20px;font-weight:700;letter-spacing:0.12em;color:#FFFFFF;text-transform:uppercase;">
                                {{ config('app.name', 'Store') }}
                            </div>
                            <div style="margin-top:6px;font-size:12px;letter-spacing:0.08em;color:#B08D57;text-transform:uppercase;">
                                {{ $eventType === 'placed' ? 'Order Confirmation' : 'Order Status Update' }}
                            </div>
                        </td>
                    </tr>

                    <!-- Greeting & Status -->
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 12px;font-size:16px;line-height:1.5;">
                                Hi <strong>{{ $order->customer_name }}</strong>,
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#4A4A46;">
                                @if ($eventType === 'placed')
                                    Thank you for your order! We've received your order and will begin processing it shortly.
                                @else
                                    Your order status has been updated. Here are the latest details for your order.
                                @endif
                            </p>

                            <!-- Order Summary Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FAF8F4;border:1px solid #E7E2D8;border-radius:12px;padding:16px 20px;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:6px 0;font-size:13px;color:#6E6A61;">Order Number</td>
                                    <td align="right" style="padding:6px 0;font-size:14px;font-weight:700;color:#141413;">{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;font-size:13px;color:#6E6A61;">Order Status</td>
                                    <td align="right" style="padding:6px 0;">
                                        <span style="display:inline-block;padding:4px 12px;border-radius:999px;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;background-color:#141413;color:#FFFFFF;">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;font-size:13px;color:#6E6A61;">Payment</td>
                                    <td align="right" style="padding:6px 0;font-size:13px;font-weight:600;color:#141413;">
                                        {{ ucwords(str_replace('-', ' ', $order->payment_method)) }} ({{ ucfirst($order->payment_status) }})
                                    </td>
                                </tr>
                            </table>

                            <!-- Items -->
                            <h3 style="margin:0 0 12px;font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6E6A61;">
                                Order Items
                            </h3>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;margin-bottom:20px;">
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td style="padding:12px 0;border-bottom:1px solid #EFECE6;">
                                            <div style="font-size:14px;font-weight:600;color:#141413;">{{ $item->product_name }}</div>
                                            <div style="margin-top:2px;font-size:12px;color:#6E6A61;">
                                                Qty: {{ $item->quantity }}
                                                @if ($item->size) · Size: {{ $item->size }} @endif
                                                @if ($item->color) · Color: {{ $item->color }} @endif
                                            </div>
                                        </td>
                                        <td align="right" style="padding:12px 0;border-bottom:1px solid #EFECE6;font-size:14px;font-weight:600;color:#141413;white-space:nowrap;">
                                            ₨{{ number_format($item->line_total) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </table>

                            <!-- Totals -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:24px;">
                                <tr>
                                    <td style="padding:4px 0;font-size:13px;color:#6E6A61;">Subtotal</td>
                                    <td align="right" style="padding:4px 0;font-size:13px;color:#141413;">₨{{ number_format($order->subtotal) }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px 0;font-size:13px;color:#6E6A61;">Shipping</td>
                                    <td align="right" style="padding:4px 0;font-size:13px;color:#141413;">₨{{ number_format($order->shipping) }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0 0;border-top:1px solid #E7E2D8;font-size:16px;font-weight:700;color:#141413;">Total</td>
                                    <td align="right" style="padding:10px 0 0;border-top:1px solid #E7E2D8;font-size:16px;font-weight:700;color:#141413;">₨{{ number_format($order->total) }}</td>
                                </tr>
                            </table>

                            <!-- Shipping Address -->
                            <div style="background-color:#FAF8F4;border-radius:12px;padding:16px 20px;margin-bottom:24px;">
                                <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#6E6A61;margin-bottom:6px;">
                                    Shipping Address
                                </div>
                                <div style="font-size:13px;line-height:1.6;color:#141413;">
                                    {{ $order->customer_name }}<br>
                                    {{ $order->street }}<br>
                                    {{ $order->city }}, {{ $order->province }} {{ $order->zip }}<br>
                                    {{ $order->phone }}
                                </div>
                            </div>

                            @if ($order->user_id)
                                <div style="text-align:center;">
                                    <a href="{{ route('orders.show', $order) }}" style="display:inline-block;padding:12px 28px;background-color:#B08D57;color:#FFFFFF;text-decoration:none;border-radius:999px;font-size:14px;font-weight:600;">
                                        View Order Details
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#FAF8F4;padding:20px 32px;text-align:center;border-top:1px solid #E7E2D8;font-size:12px;color:#6E6A61;">
                            Thank you for shopping with {{ config('app.name', 'us') }}.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

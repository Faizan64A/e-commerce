<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->order_number }} — Revecart</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #141413; background: #F5F3EE; margin: 0; padding: 24px; }
        .sheet { max-width: 780px; margin: 0 auto; background: #fff; border: 1px solid #E7E2D8; border-radius: 16px; padding: 36px; }
        .toolbar { max-width: 780px; margin: 0 auto 16px; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { padding: 9px 18px; border-radius: 999px; font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer; border: 1px solid #141413; }
        .btn-dark { background: #141413; color: #fff; }
        .btn-light { background: #fff; color: #141413; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #E7E2D8; padding-bottom: 20px; margin-bottom: 24px; }
        .brand { font-size: 22px; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; }
        .brand span { color: #B08D57; }
        .meta { text-align: right; font-size: 13px; color: #6E6A61; line-height: 1.6; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 28px; font-size: 13px; line-height: 1.6; }
        .label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #6E6A61; margin-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 13px; }
        th { text-align: left; padding: 10px 8px; border-bottom: 2px solid #141413; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; color: #6E6A61; }
        td { padding: 12px 8px; border-bottom: 1px solid #EFECE6; }
        .right { text-align: right; }
        .totals { width: 260px; margin-left: auto; font-size: 13px; }
        .totals div { display: flex; justify-content: space-between; padding: 5px 0; }
        .totals .grand { border-top: 2px solid #141413; margin-top: 8px; padding-top: 10px; font-size: 16px; font-weight: 700; }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { border: none; border-radius: 0; padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    @if (empty($isPdf))
        <div class="toolbar no-print">
            <button type="button" class="btn btn-light" onclick="window.print()">Print Invoice</button>
            <a href="{{ route('admin.orders.invoice', ['order' => $order, 'download' => 1]) }}" class="btn btn-dark">Download Invoice</a>
        </div>
    @endif

    <div class="sheet">
        <div class="header">
            <div>
                <div class="brand">REVE<span>CART</span></div>
                <div style="font-size:12px;color:#6E6A61;margin-top:4px;">Order Invoice</div>
            </div>
            <div class="meta">
                <div><strong>Invoice #:</strong> {{ $order->order_number }}</div>
                <div><strong>Date:</strong> {{ $order->created_at?->format('d M Y, h:i A') }}</div>
                <div><strong>Status:</strong> {{ ucfirst($order->status) }}</div>
            </div>
        </div>

        <div class="grid">
            <div>
                <div class="label">Billed &amp; Shipped To</div>
                <div><strong>{{ $order->customer_name }}</strong></div>
                <div>{{ $order->street }}</div>
                <div>{{ $order->city }}, {{ $order->province }} {{ $order->zip }}</div>
                <div>{{ $order->phone }} · {{ $order->email }}</div>
            </div>
            <div>
                <div class="label">Payment Details</div>
                <div><strong>Method:</strong> {{ ucwords(str_replace('-', ' ', $order->payment_method)) }}</div>
                <div><strong>Status:</strong> {{ ucfirst($order->payment_status) }}</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Variant / SKU</th>
                    <th class="right">Qty</th>
                    <th class="right">Unit Price</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td><strong>{{ $item->product_name }}</strong></td>
                        <td>{{ $item->size }} / {{ $item->color }} @if($item->sku) · {{ $item->sku }} @endif</td>
                        <td class="right">{{ $item->quantity }}</td>
                        <td class="right">₨{{ number_format($item->unit_price) }}</td>
                        <td class="right">₨{{ number_format($item->line_total ?? ($item->unit_price * $item->quantity)) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div><span>Subtotal</span><span>₨{{ number_format($order->subtotal) }}</span></div>
            <div><span>Shipping</span><span>{{ ($order->shipping_fee ?? $order->shipping ?? 0) === 0 ? 'Free' : '₨'.number_format($order->shipping_fee ?? $order->shipping ?? 0) }}</span></div>
            <div class="grand"><span>Total</span><span>₨{{ number_format($order->total) }}</span></div>
        </div>
    </div>

    @if (!empty($autoPrint))
        <script>window.addEventListener('load', () => window.print());</script>
    @endif
</body>
</html>

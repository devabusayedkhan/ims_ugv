<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $sale->invoice_no }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        .row { display:flex; justify-content:space-between; }
        table { width:100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border-bottom: 1px solid #ddd; padding: 8px; font-size: 14px; text-align:left; }
        th { background:#f5f5f5; }
        .right { text-align:right; }
        .totals { width: 320px; margin-left:auto; margin-top: 14px; }
        .totals .row { margin: 6px 0; }
        @media print { button { display:none; } }
    </style>
</head>
<body>
    <button onclick="window.print()">Print</button>
    <h2>Invoice: {{ $sale->invoice_no }}</h2>
    <div class="row">
        <div>
            <div><strong>Customer:</strong> {{ $sale->customer_name }}</div>
            <div><strong>Phone:</strong> {{ $sale->customer_phone }}</div>
        </div>
        <div>
            <div><strong>Date:</strong> {{ $sale->sold_at->format('Y-m-d H:i') }}</div>
            <div><strong>By:</strong> {{ $sale->user?->name ?? '—' }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th>Qty</th>
                <th>Unit</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $it)
                <tr>
                    <td>{{ $it->product_name }}</td>
                    <td>{{ $it->sku }}</td>
                    <td>{{ $it->qty }}</td>
                    <td>{{ number_format($it->unit_price,2) }}</td>
                    <td class="right">{{ number_format($it->line_total,2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="row"><span>Subtotal</span><span>{{ number_format($sale->subtotal,2) }}</span></div>
        <div class="row"><span>Discount</span><span>{{ number_format($sale->discount,2) }}</span></div>
        <div class="row"><span>Tax</span><span>{{ number_format($sale->tax,2) }}</span></div>
        <hr>
        <div class="row"><strong>Grand Total</strong><strong>{{ number_format($sale->total,2) }}</strong></div>
        <div class="row"><span>Paid</span><span>{{ number_format($sale->paid,2) }}</span></div>
        <div class="row"><span>Due</span><span>{{ number_format($sale->due,2) }}</span></div>
    </div>

    @if($sale->notes)
        <p><strong>Notes:</strong> {{ $sale->notes }}</p>
    @endif
</body>
</html>

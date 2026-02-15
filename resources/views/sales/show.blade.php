@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-semibold">Invoice: {{ $sale->invoice_no }}</h1>
    <div class="flex items-center gap-2">
        <a class="bg-gray-900 text-white px-3 py-2 rounded" href="{{ route('sales.print', $sale) }}" target="_blank">Print</a>
        <a class="underline" href="{{ route('sales.index') }}">Back</a>
    </div>
</div>

<div class="bg-white rounded p-4 shadow">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
        <div>
            <div class="text-sm text-gray-500">Customer</div>
            <div class="font-semibold">{{ $sale->customer_name }}</div>
            <div class="text-sm">{{ $sale->customer_phone }}</div>
        </div>
        <div>
            <div class="text-sm text-gray-500">Date</div>
            <div class="font-semibold">{{ $sale->sold_at->format('Y-m-d H:i') }}</div>
        </div>
        <div>
            <div class="text-sm text-gray-500">Created By</div>
            <div class="font-semibold">{{ $sale->user?->name ?? '—' }}</div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left border-b">
                    <th class="py-2">Product</th>
                    <th>SKU</th>
                    <th>Qty</th>
                    <th>Unit</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $it)
                    <tr class="border-b">
                        <td class="py-2">{{ $it->product_name }}</td>
                        <td>{{ $it->sku }}</td>
                        <td>{{ $it->qty }}</td>
                        <td>{{ number_format($it->unit_price,2) }}</td>
                        <td class="text-right">{{ number_format($it->line_total,2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3">
        <div class="md:col-span-2">
            <div class="text-sm text-gray-500">Notes</div>
            <div>{{ $sale->notes ?? '—' }}</div>
        </div>
        <div class="bg-gray-50 rounded p-3">
            <div class="flex justify-between text-sm"><span>Subtotal</span><span>{{ number_format($sale->subtotal,2) }}</span></div>
            <div class="flex justify-between text-sm"><span>Discount</span><span>{{ number_format($sale->discount,2) }}</span></div>
            <div class="flex justify-between text-sm"><span>Tax</span><span>{{ number_format($sale->tax,2) }}</span></div>
            <hr class="my-2">
            <div class="flex justify-between font-semibold"><span>Grand Total</span><span>{{ number_format($sale->total,2) }}</span></div>
            <div class="flex justify-between text-sm"><span>Paid</span><span>{{ number_format($sale->paid,2) }}</span></div>
            <div class="flex justify-between text-sm"><span>Due</span><span>{{ number_format($sale->due,2) }}</span></div>
        </div>
    </div>
</div>
@endsection

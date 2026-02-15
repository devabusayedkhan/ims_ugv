@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-semibold">Sales Invoices</h1>
    <a class="bg-gray-900 text-white px-3 py-2 rounded" href="{{ route('sales.index') }}">New Sale</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead>
        <tr class="text-left border-b">
            <th class="p-3">Invoice</th>
            <th class="p-3">Date</th>
            <th class="p-3">Customer</th>
            <th class="p-3">Phone</th>
            <th class="p-3">Total</th>
            <th class="p-3">Paid</th>
            <th class="p-3">Due</th>
            <th class="p-3 w-40">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sales as $s)
            <tr class="border-b">
                <td class="p-3 font-medium">{{ $s->invoice_no }}</td>
                <td class="p-3">{{ $s->sold_at?->format('Y-m-d') }}</td>
                <td class="p-3">{{ $s->customer_name }}</td>
                <td class="p-3">{{ $s->customer_phone }}</td>
                <td class="p-3">{{ number_format($s->total,2) }}</td>
                <td class="p-3">{{ number_format($s->paid,2) }}</td>
                <td class="p-3">{{ number_format($s->due,2) }}</td>
                <td class="p-3">
                    <a class="underline" href="{{ route('sales.show', $s) }}">View</a>
                    <a class="underline ml-2" href="{{ route('sales.print', $s) }}" target="_blank">Print</a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>

<div class="mt-4">{{ $sales->links() }}</div>
@endsection

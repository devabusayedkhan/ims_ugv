@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded p-4 shadow">
        <div class="text-sm text-gray-500">Total Products</div>
        <div class="text-2xl font-semibold">{{ $totalProducts }}</div>
    </div>
    <div class="bg-white rounded p-4 shadow">
        <div class="text-sm text-gray-500">Low Stock (<= Reorder)</div>
        <div class="text-2xl font-semibold">{{ $lowStockCount }}</div>
    </div>
    <div class="bg-white rounded p-4 shadow">
        <div class="text-sm text-gray-500">Today Sales Total</div>
        <div class="text-2xl font-semibold">{{ number_format($todaySalesTotal, 2) }}</div>
    </div>
</div>

<div class="bg-white rounded p-4 shadow">
    <div class="flex items-center justify-between mb-3">
        <h2 class="font-semibold">Today Stock Movements</h2>
        <a href="{{ route('stock.create') }}" class="text-sm underline">New movement</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left border-b">
                    <th class="py-2">Time</th>
                    <th>Product</th>
                    <th>Type</th>
                    <th>Qty</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                @forelse($todayMovements as $m)
                    <tr class="border-b">
                        <td class="py-2">{{ $m->moved_at->format('H:i') }}</td>
                        <td>{{ $m->product?->name }}</td>
                        <td>{{ $m->type }}</td>
                        <td>{{ $m->quantity }}</td>
                        <td>{{ $m->note }}</td>
                    </tr>
                @empty
                    <tr><td class="py-3 text-gray-500" colspan="5">No movements today</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

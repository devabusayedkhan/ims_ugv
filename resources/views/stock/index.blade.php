@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-semibold">Stock Movements</h1>
    <a class="bg-gray-900 text-white px-3 py-2 rounded" href="{{ route('stock.create') }}">New</a>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead>
        <tr class="text-left border-b">
            <th class="p-3">Date</th>
            <th class="p-3">Product</th>
            <th class="p-3">Type</th>
            <th class="p-3">Qty</th>
            <th class="p-3">Note</th>
        </tr>
    </thead>
    <tbody>
        @foreach($movements as $m)
            <tr class="border-b">
                <td class="p-3">{{ $m->moved_at->format('Y-m-d H:i') }}</td>
                <td class="p-3">{{ $m->product?->name }}</td>
                <td class="p-3">{{ $m->type }}</td>
                <td class="p-3">{{ $m->quantity }}</td>
                <td class="p-3">{{ $m->note }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
<div class="mt-4">{{ $movements->links() }}</div>
@endsection

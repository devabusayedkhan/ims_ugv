@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-semibold">Products</h1>
    <a class="bg-gray-900 text-white px-3 py-2 rounded" href="{{ route('products.create') }}">Add</a>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead>
        <tr class="text-left border-b">
            <th class="p-3">Name</th>
            <th class="p-3">SKU</th>
            <th class="p-3">Category</th>
            <th class="p-3">Price</th>
            <th class="p-3">Stock</th>
            <th class="p-3">Reorder</th>
            <th class="p-3 w-40">Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach($products as $p)
        <tr class="border-b">
            <td class="p-3">{{ $p->name }}</td>
            <td class="p-3">{{ $p->sku }}</td>
            <td class="p-3">{{ $p->category?->name }}</td>
            <td class="p-3">{{ number_format($p->price,2) }}</td>
            <td class="p-3">{{ $p->current_stock }}</td>
            <td class="p-3">{{ $p->reorder_level }}</td>
            <td class="p-3">
                <a class="underline" href="{{ route('products.edit', $p) }}">Edit</a>
                <form class="inline" method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Delete?')">
                    @csrf @method('DELETE')
                    <button class="underline text-red-700 ml-2">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection

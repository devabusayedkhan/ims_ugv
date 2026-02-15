@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-semibold mb-4">Edit Product</h1>
<div class="bg-white rounded p-4 shadow max-w-3xl">
<form method="POST" action="{{ route('products.update', $product) }}" class="space-y-3">
    @csrf @method('PUT')
    <div>
        <label class="text-sm">Category</label>
        <select name="category_id" class="w-full border rounded px-3 py-2">
            <option value="">-- None --</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? null)==$c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
            <label class="text-sm">Name</label>
            <input name="name" value="{{ old('name', $product->name ?? '') }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm">SKU</label>
            <input name="sku" value="{{ old('sku', $product->sku ?? '') }}" class="w-full border rounded px-3 py-2" required>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <div>
            <label class="text-sm">Price</label>
            <input name="price" value="{{ old('price', $product->price ?? 0) }}" class="w-full border rounded px-3 py-2" type="number" step="0.01" min="0" required>
        </div>
        <div>
            <label class="text-sm">Stock</label>
            <input name="current_stock" value="{{ old('current_stock', $product->current_stock ?? 0) }}" class="w-full border rounded px-3 py-2" type="number" min="0" required>
        </div>
        <div>
            <label class="text-sm">Reorder Level</label>
            <input name="reorder_level" value="{{ old('reorder_level', $product->reorder_level ?? 0) }}" class="w-full border rounded px-3 py-2" type="number" min="0" required>
        </div>
        <div class="flex items-end">
            <label class="text-sm inline-flex items-center gap-2">
                <input type="checkbox" name="is_active" @checked(old('is_active', ($product->is_active ?? true)))>
                Active
            </label>
        </div>
    </div>
    <button class="bg-gray-900 text-white px-3 py-2 rounded">Update</button>
    <a class="underline ml-2" href="{{ route('products.index') }}">Back</a>
</form>
</div>
@endsection

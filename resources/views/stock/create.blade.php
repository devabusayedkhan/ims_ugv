@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-semibold mb-4">New Stock Movement</h1>
<div class="bg-white rounded p-4 shadow max-w-2xl">
<form method="POST" action="{{ route('stock.store') }}" class="space-y-3">
    @csrf
    <div>
        <label class="text-sm">Product</label>
        <select name="product_id" class="w-full border rounded px-3 py-2" required>
            @foreach($products as $p)
                <option value="{{ $p->id }}" @selected(old('product_id')==$p->id)>{{ $p->name }} (Stock: {{ $p->current_stock }})</option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <div>
            <label class="text-sm">Type</label>
            <select name="type" class="w-full border rounded px-3 py-2" required>
                <option value="IN" @selected(old('type')=='IN')>IN</option>
                <option value="OUT" @selected(old('type')=='OUT')>OUT</option>
                <option value="ADJUST" @selected(old('type')=='ADJUST')>ADJUST (+)</option>
            </select>
        </div>
        <div>
            <label class="text-sm">Quantity</label>
            <input name="quantity" value="{{ old('quantity', 1) }}" class="w-full border rounded px-3 py-2" type="number" min="1" required>
        </div>
        <div>
            <label class="text-sm">Date/Time</label>
            <input name="moved_at" value="{{ old('moved_at') }}" class="w-full border rounded px-3 py-2" type="datetime-local">
        </div>
    </div>

    <div>
        <label class="text-sm">Note</label>
        <input name="note" value="{{ old('note') }}" class="w-full border rounded px-3 py-2">
    </div>

    <button class="bg-gray-900 text-white px-3 py-2 rounded">Save</button>
    <a class="underline ml-2" href="{{ route('stock.index') }}">Back</a>
</form>
</div>
@endsection

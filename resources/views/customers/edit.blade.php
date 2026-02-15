@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-semibold mb-4">Edit Customer</h1>
<div class="bg-white rounded p-4 shadow max-w-2xl">
<form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-3">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
            <label class="text-sm">Name</label>
            <input name="name" value="{{ old('name', $customer->name) }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm">Phone</label>
            <input name="phone" value="{{ old('phone', $customer->phone) }}" class="w-full border rounded px-3 py-2" required>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
            <label class="text-sm">Email (optional)</label>
            <input name="email" value="{{ old('email', $customer->email) }}" class="w-full border rounded px-3 py-2" type="email">
        </div>
        <div>
            <label class="text-sm">Address (optional)</label>
            <input name="address" value="{{ old('address', $customer->address) }}" class="w-full border rounded px-3 py-2">
        </div>
    </div>
    <button class="bg-gray-900 text-white px-3 py-2 rounded">Update</button>
    <a class="underline ml-2" href="{{ route('customers.index') }}">Back</a>
</form>
</div>
@endsection

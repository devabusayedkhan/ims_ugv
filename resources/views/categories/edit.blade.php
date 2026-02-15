@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-semibold mb-4">Edit Category</h1>
<div class="bg-white rounded p-4 shadow max-w-lg">
<form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-3">
    @csrf @method('PUT')
    <div>
        <label class="text-sm">Name</label>
        <input name="name" value="{{ old('name', $category->name) }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <button class="bg-gray-900 text-white px-3 py-2 rounded">Update</button>
    <a class="underline ml-2" href="{{ route('categories.index') }}">Back</a>
</form>
</div>
@endsection

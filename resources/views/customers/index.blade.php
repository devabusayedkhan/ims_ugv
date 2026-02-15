@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-semibold">Customers</h1>
    <a class="bg-gray-900 text-white px-3 py-2 rounded" href="{{ route('customers.create') }}">Add</a>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead><tr class="text-left border-b">
        <th class="p-3">Name</th><th class="p-3">Phone</th><th class="p-3">Email</th><th class="p-3">Address</th><th class="p-3 w-40">Action</th>
    </tr></thead>
    <tbody>
    @foreach($customers as $c)
        <tr class="border-b">
            <td class="p-3">{{ $c->name }}</td>
            <td class="p-3">{{ $c->phone }}</td>
            <td class="p-3">{{ $c->email }}</td>
            <td class="p-3">{{ $c->address }}</td>
            <td class="p-3">
                <a class="underline" href="{{ route('customers.edit', $c) }}">Edit</a>
                <form class="inline" method="POST" action="{{ route('customers.destroy', $c) }}" onsubmit="return confirm('Delete?')">
                    @csrf @method('DELETE')
                    <button class="underline text-red-700 ml-2">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div class="mt-4">{{ $customers->links() }}</div>
@endsection

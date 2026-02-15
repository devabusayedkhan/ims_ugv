@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded p-6 shadow">
    <h1 class="text-xl font-semibold mb-4">Login</h1>
    <form method="POST" action="{{ route('login.submit') }}" class="space-y-3">
        @csrf
        <div>
            <label class="text-sm">Email</label>
            <input name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2" type="email" required>
        </div>
        <div>
            <label class="text-sm">Password</label>
            <input name="password" class="w-full border rounded px-3 py-2" type="password" required>
        </div>
        <div class="flex items-center justify-between">
            <label class="text-sm"><input type="checkbox" name="remember"> Remember</label>
            <a class="text-sm underline" href="{{ route('register') }}">Create account</a>
        </div>
        <button class="w-full bg-gray-900 text-white rounded px-3 py-2">Login</button>
    </form>
</div>
@endsection

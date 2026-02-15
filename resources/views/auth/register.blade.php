@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded p-6 shadow">
    <h1 class="text-xl font-semibold mb-4">Register</h1>
    <form method="POST" action="{{ route('register.submit') }}" class="space-y-3">
        @csrf
        <div>
            <label class="text-sm">Name</label>
            <input name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm">Email</label>
            <input name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2" type="email" required>
        </div>
        <div>
            <label class="text-sm">Password</label>
            <input name="password" class="w-full border rounded px-3 py-2" type="password" required>
        </div>
        <div>
            <label class="text-sm">Confirm Password</label>
            <input name="password_confirmation" class="w-full border rounded px-3 py-2" type="password" required>
        </div>
        <div class="flex items-center justify-between">
            <a class="text-sm underline" href="{{ route('login') }}">Already have account?</a>
        </div>
        <button class="w-full bg-gray-900 text-white rounded px-3 py-2">Register</button>
    </form>
</div>
@endsection

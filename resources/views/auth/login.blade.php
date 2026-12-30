@extends('layouts.auth')

@section('title', 'Login')

@section('content')

<h2 class="text-xl font-semibold mb-5">Login</h2>

<form method="POST" action="{{ route('login.store') }}">
    @csrf

    <label for="email" class="block mb-2">Email</label>
    <input type="email" id="email" name="email"
           value="{{ old('email') }}" required
           class="w-full border rounded-lg p-3 mb-4">

    <label for="password" class="block mb-2">Password</label>
    <input type="password" id="password" name="password" required
           class="w-full border rounded-lg p-3 mb-4">

    <button type="submit"
            class="w-full bg-green-900 text-white p-3 rounded-lg hover:bg-green-800">
        Login
    </button>
</form>

<p class="text-center mt-4 text-sm">
    Don't have an account?
    <a href="{{ route('register') }}"
       class="text-green-800 font-semibold">Register</a>
</p>

@endsection
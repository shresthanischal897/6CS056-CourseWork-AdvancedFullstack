@extends('layouts.auth')

@section('title', 'Register')

@section('content')

<h2 class="text-xl font-semibold mb-5">Register</h2>

<form method="POST" action="{{ route('register.store') }}">
    @csrf

    <label for="name" class="block mb-2">Name</label>
    <input type="text" id="name" name="name"
           value="{{ old('name') }}" required
           class="w-full border rounded-lg p-3 mb-4">

    <label for="email" class="block mb-2">Email</label>
    <input type="email" id="email" name="email"
           value="{{ old('email') }}" required
           class="w-full border rounded-lg p-3 mb-4">

    <label for="password" class="block mb-2">Password</label>
    <input type="password" id="password" name="password" required
           class="w-full border rounded-lg p-3 mb-4">

    <label for="password_confirmation" class="block mb-2">
        Confirm Password
    </label>
    <input type="password" id="password_confirmation"
           name="password_confirmation" required
           class="w-full border rounded-lg p-3 mb-4">

    <button type="submit"
            class="w-full bg-green-900 text-white p-3 rounded-lg hover:bg-green-800">
        Register
    </button>
</form>

<p class="text-center mt-4 text-sm">
    Already have an account?
    <a href="{{ route('login') }}"
       class="text-green-800 font-semibold">Login</a>
</p>

@endsection
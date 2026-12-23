@extends('layouts.app')

@section('title', 'Register | TrainingHub')

@section('content')
<div class="mb-6 text-center">
    <h1 class="text-2xl font-bold">Create Your Account</h1>
    <p class="mt-1 text-gray-600">Register to access the TrainingHub management system.</p>
</div>

@if($errors->any())
    <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-700">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('register.store') }}">
    @csrf

    <div class="mb-5">
        <label class="mb-1 block text-sm font-medium" for="name">Full Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            placeholder="Enter your full name"
            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" required
        >
        @error('name')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-5">
        <label class="mb-1 block text-sm font-medium" for="email">Email Address</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Enter your email address"
            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" required
        >
        @error('email')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-5">
        <label class="mb-1 block text-sm font-medium" for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Create a password"
            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" required
        >
        @error('password')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-5">
        <label class="mb-1 block text-sm font-medium" for="password_confirmation">Confirm Password</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            placeholder="Confirm your password"
            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" required
        >
    </div>

    <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
        Create Account
    </button>
</form>

<div class="mt-6 text-center text-sm text-gray-600">
    Already have an account?
    <a class="font-medium text-blue-600 hover:text-blue-700" href="{{ route('login') }}">Sign in</a>
</div>
@endsection

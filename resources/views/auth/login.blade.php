@extends('layouts.app')

@section('title', 'Login | TrainingHub')

@section('content')
<div class="mb-6 text-center">
    <h1 class="text-2xl font-bold">Welcome Back</h1>
    <p class="mt-1 text-gray-600">Sign in to continue to your TrainingHub account.</p>
</div>

@if($errors->any())
    <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-700">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('login.store') }}">
    @csrf

    <div class="mb-5">
        <label class="mb-1 block text-sm font-medium" for="email">Email Address</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Enter your email address"
            required
            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" autofocus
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
            placeholder="Enter your password"
            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" required
        >
        @error('password')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-5 text-sm text-gray-600">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="remember" value="1"
                {{ old('remember') ? 'checked' : '' }}>
            Remember me
        </label>
    </div>

    <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
        Sign In
    </button>
</form>

<div class="mt-6 text-center text-sm text-gray-600">
    Don't have an account?
    <a class="font-medium text-blue-600 hover:text-blue-700" href="{{ route('register') }}">Create an account</a>
</div>
@endsection

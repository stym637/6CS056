@extends('layouts.app')

@section('title', 'Register | TrainingHub')

@section('content')
<div class="auth-header">
    <h1>Create Your Account</h1>
    <p>Register to access the TrainingHub management system.</p>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('register.store') }}">
    @csrf

    <div class="form-group">
        <label for="name">Full Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            placeholder="Enter your full name"
            required
        >
        @error('name')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="email">Email Address</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Enter your email address"
            required
        >
        @error('email')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Create a password"
            required
        >
        @error('password')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation">Confirm Password</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            placeholder="Confirm your password"
            required
        >
    </div>

    <button type="submit" class="btn btn-block">
        Create Account
    </button>
</form>

<div class="auth-footer">
    Already have an account?
    <a href="{{ route('login') }}">Sign in</a>
</div>
@endsection

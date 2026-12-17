@extends('layouts.app')

@section('title', 'Login | TrainingHub')

@section('content')
<div class="auth-header">
    <h1>Welcome Back</h1>
    <p>Sign in to continue to your TrainingHub account.</p>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('login.store') }}">
    @csrf

    <div class="form-group">
        <label for="email">Email Address</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Enter your email address"
            required
            autofocus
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
            placeholder="Enter your password"
            required
        >
        @error('password')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="remember-row">
        <label>
            <input type="checkbox" name="remember" value="1"
                {{ old('remember') ? 'checked' : '' }}>
            Remember me
        </label>
    </div>

    <button type="submit" class="btn btn-block">
        Sign In
    </button>
</form>

<div class="auth-footer">
    Don't have an account?
    <a href="{{ route('register') }}">Create an account</a>
</div>
@endsection

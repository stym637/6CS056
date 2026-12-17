
@extends('layouts.app')

@section('title', 'Add Student')
@section('heading', 'Add New Student')

@section('content')
<div class="page-heading">
    <div>
        <h1>Add Student</h1>
        <p>Enter the student's information below.</p>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">
        Back to Students
    </a>
</div>

<div class="panel">
    <h3>Student Information</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}" placeholder="Enter full name">
            @error('name') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" placeholder="Enter email address">
            @error('email') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone"
                   value="{{ old('phone') }}" placeholder="Enter phone number">
            @error('phone') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address"
                      placeholder="Enter address">{{ old('address') }}</textarea>
            @error('address') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="date_of_birth">Date of Birth</label>
            <input type="date" id="date_of_birth" name="date_of_birth"
                   value="{{ old('date_of_birth') }}">
            @error('date_of_birth') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Save Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection


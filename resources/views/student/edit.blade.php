
@extends('layouts.app')

@section('title', 'Edit Student')
@section('heading', 'Edit Student')

@section('content')
<div class="page-heading">
    <div>
        <h1>Edit Student</h1>
        <p>Update the student's information.</p>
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

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name', $student->name) }}">
            @error('name') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email', $student->email) }}">
            @error('email') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone"
                   value="{{ old('phone', $student->phone) }}">
            @error('phone') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address">{{ old('address', $student->address) }}</textarea>
            @error('address') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="date_of_birth">Date of Birth</label>
            <input type="date" id="date_of_birth" name="date_of_birth"
                   value="{{ old('date_of_birth', $student->date_of_birth) }}">
            @error('date_of_birth') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Update Student</button>
            <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection


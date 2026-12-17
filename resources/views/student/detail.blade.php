
@extends('layouts.app')

@section('title', 'Student Details')
@section('heading', 'Student Details')

@section('content')
<div class="page-heading">
    <div>
        <h1>Student Profile</h1>
        <p>View the student's registered information.</p>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">
        Back to Students
    </a>
</div>

<div class="details-panel">
    <h3>Personal Information</h3>

    <div class="detail-row">
        <div class="detail-label">Student ID</div>
        <div class="detail-value">{{ $student->id }}</div>
    </div>

    <div class="detail-row">
        <div class="detail-label">Full Name</div>
        <div class="detail-value">{{ $student->name }}</div>
    </div>

    <div class="detail-row">
        <div class="detail-label">Email Address</div>
        <div class="detail-value">{{ $student->email }}</div>
    </div>

    <div class="detail-row">
        <div class="detail-label">Phone Number</div>
        <div class="detail-value">{{ $student->phone }}</div>
    </div>

    <div class="detail-row">
        <div class="detail-label">Address</div>
        <div class="detail-value">{{ $student->address ?? 'Not provided' }}</div>
    </div>

    <div class="detail-row">
        <div class="detail-label">Date of Birth</div>
        <div class="detail-value">{{ $student->date_of_birth ?? 'Not provided' }}</div>
    </div>

    <div class="form-actions">
        <a href="{{ route('students.edit', $student) }}" class="btn">Edit Student</a>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
</div>
@endsection


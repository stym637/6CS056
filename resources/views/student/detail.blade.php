
@extends('layouts.app')

@section('title', 'Student Details')
@section('heading', 'Student Details')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">Student Profile</h1>
        <p class="mt-1 text-gray-600">View the student's registered information.</p>
    </div>
    <a href="{{ route('students.index') }}" class="rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 hover:bg-gray-300">
        Back to Students
    </a>
</div>

<div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <h3 class="mb-6 text-lg font-semibold">Personal Information</h3>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div><div class="text-sm text-gray-500">Student ID</div><div class="font-medium">{{ $student->id }}</div>
    </div>

    <div class="detail-row">
        <div class="text-sm text-gray-500">Full Name</div><div class="font-medium">{{ $student->name }}</div>
    </div>

    <div class="detail-row">
        <div class="text-sm text-gray-500">Email Address</div><div class="font-medium">{{ $student->email }}</div>
    </div>

    <div class="detail-row">
        <div class="text-sm text-gray-500">Phone Number</div><div class="font-medium">{{ $student->phone }}</div>
    </div>

    <div class="detail-row">
        <div class="text-sm text-gray-500">Address</div><div class="font-medium">{{ $student->address ?? 'Not provided' }}</div>
    </div>

    <div class="detail-row">
        <div class="text-sm text-gray-500">Date of Birth</div><div class="font-medium">{{ $student->date_of_birth ?? 'Not provided' }}</div>
    </div>

    </div><div class="mt-6 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('students.edit', $student) }}" class="rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">Edit Student</a>
        <a href="{{ route('students.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-center font-medium text-gray-800 hover:bg-gray-300">Back to List</a>
    </div>
</div>
@endsection


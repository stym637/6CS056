
@extends('layouts.app')

@section('title', 'Edit Student')
@section('heading', 'Edit Student')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">Edit Student</h1>
        <p class="mt-1 text-gray-600">Update the student's information.</p>
    </div>
    <a href="{{ route('students.index') }}" class="rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 hover:bg-gray-300">
        Back to Students
    </a>
</div>

<div class="w-full rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <h3 class="mb-6 text-lg font-semibold">Student Information</h3>

    @if($errors->any())
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-700">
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

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="name">Full Name</label>
            <input type="text" id="name" name="name"
                   class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" value="{{ old('name', $student->name) }}">
            @error('name') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" value="{{ old('email', $student->email) }}">
            @error('email') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone"
                   class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" value="{{ old('phone', $student->phone) }}">
            @error('phone') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="address">Address</label>
            <textarea class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" id="address" name="address">{{ old('address', $student->address) }}</textarea>
            @error('address') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="mb-6">
            <label class="mb-1 block text-sm font-medium" for="date_of_birth">Date of Birth</label>
            <input type="date" id="date_of_birth" name="date_of_birth"
                   class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" value="{{ old('date_of_birth', $student->date_of_birth) }}">
            @error('date_of_birth') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Update Student</button>
            <a href="{{ route('students.show', $student) }}" class="rounded-md bg-gray-200 px-4 py-2 text-center font-medium text-gray-800 hover:bg-gray-300">Cancel</a>
        </div>
    </form>
</div>
@endsection


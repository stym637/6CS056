@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Course Details</h1>

    <div class="grid grid-cols-1 gap-4 rounded-lg border border-gray-200 bg-white p-5 shadow-sm md:grid-cols-2 sm:p-8">
    <p><span class="block text-sm text-gray-500">ID</span>
        {{ $course->id }}
    </p>

    <p>
        <span class="block text-sm text-gray-500">Name</span>
        {{ $course->name }}
    </p>

    <p>
        <span class="block text-sm text-gray-500">Description</span>
        {{ $course->description }}
    </p>

    <p>
        <span class="block text-sm text-gray-500">Duration</span>
        {{ $course->duration }}
    </p>

    <p>
        <span class="block text-sm text-gray-500">Fee</span>
        {{ number_format($course->fee, 2) }}
    </p>

    <p>
        <span class="block text-sm text-gray-500">Difficulty</span>
        {{ $course->difficulty }}
    </p>

    <p>
        <span class="block text-sm text-gray-500">Active</span>
        {{ $course->is_active ? 'Yes' : 'No' }}
    </p>

    <div class="col-span-full flex flex-col gap-3 pt-2 sm:flex-row"><a class="rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700" href="{{ route('courses.edit', $course) }}">
        Edit Course
    </a>

    <br>

    <a class="rounded-md bg-gray-200 px-4 py-2 text-center font-medium text-gray-800 hover:bg-gray-300" href="{{ route('courses.index') }}">
        Back to Courses
    </a></div></div>
@endsection

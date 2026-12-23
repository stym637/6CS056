
@extends('layouts.app')

@section('title', 'Add Course')
@section('heading', 'Add New Course')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">Add New Course</h1>
        <p class="mt-1 text-gray-600">Create a course and configure its details.</p>
    </div>
    <a href="{{ route('courses.index') }}" class="rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 hover:bg-gray-300">
        Back to Courses
    </a>
</div>

<div class="w-full rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <h3 class="mb-6 text-lg font-semibold">Course Information</h3>

    @include('partials.errors')

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="name">Course Name</label>
            <input type="text" id="name" name="name"
                   class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" value="{{ old('name') }}" placeholder="Enter course name">
        </div>

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="description">Description</label>
            <textarea id="description" name="description"
                      class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" placeholder="Describe the course">{{ old('description') }}</textarea>
        </div>

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="duration">Duration</label>
            <input type="number" id="duration" name="duration"
                   class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" value="{{ old('duration') }}" placeholder="Duration">
        </div>

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="fee">Course Fee</label>
            <input type="number" step="0.01" id="fee" name="fee"
                   class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" value="{{ old('fee') }}" placeholder="Enter course fee">
        </div>

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="difficulty">Difficulty Level</label>
            <select class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" id="difficulty" name="difficulty">
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}"
                        {{ old('difficulty') === $level ? 'selected' : '' }}>
                        {{ $level }}
                    </option>
                @endforeach
            </select>
        </div>

        <input type="hidden" name="is_active" value="0">

        <div class="mb-6">
            <label>
                <input type="checkbox" id="is_active" name="is_active"
                       value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                Active Course
            </label>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Save Course</button>
            <a href="{{ route('courses.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-center font-medium text-gray-800 hover:bg-gray-300">Cancel</a>
        </div>
    </form>
</div>
@endsection


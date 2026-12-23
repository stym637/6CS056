@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Edit Course</h1>

    @include('partials.errors')

    <form class="w-full rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8"
        action="{{ route('courses.update', $course) }}"
        method="POST"
    >
        @csrf

        @method('PUT')

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="name">Name</label>

            <input
                type="text"
                id="name"
                name="name"
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" value="{{ old('name', $course->name) }}"
            >
        </div>

        <br>

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="description">Description</label>

            <textarea
                id="description"
                name="description"
            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">{{ old('description', $course->description) }}</textarea>
        </div>

        <br>

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="duration">Duration</label>

            <input
                type="number"
                id="duration"
                name="duration"
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" value="{{ old('duration', $course->duration) }}"
            >
        </div>

        <br>

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="fee">Fee</label>

            <input
                type="number"
                step="0.01"
                id="fee"
                name="fee"
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" value="{{ old('fee', $course->fee) }}"
            >
        </div>

        <br>

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium" for="difficulty">Difficulty</label>

            <select class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" id="difficulty" name="difficulty">
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option
                        value="{{ $level }}"
                        {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}
                    >
                        {{ $level }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <input
            type="hidden"
            name="is_active"
            value="0"
        >

        <label class="mb-6 block text-sm font-medium" for="is_active">
            <input
                type="checkbox"
                id="is_active"
                name="is_active"
                value="1"
                {{ old('is_active', $course->is_active) ? 'checked' : '' }}
            >

            Active
        </label>

        <br><br>

        <button class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700" type="submit">
            Update Course
        </button>
    </form>

    <br>

    <a class="mt-4 inline-block rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 hover:bg-gray-300" href="{{ route('courses.index') }}">
        Back to Courses
    </a>
@endsection

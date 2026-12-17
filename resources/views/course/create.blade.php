
@extends('layouts.app')

@section('title', 'Add Course')
@section('heading', 'Add New Course')

@section('content')
<div class="page-heading">
    <div>
        <h1>Add New Course</h1>
        <p>Create a course and configure its details.</p>
    </div>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">
        Back to Courses
    </a>
</div>

<div class="panel">
    <h3>Course Information</h3>

    @include('partials.errors')

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Course Name</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}" placeholder="Enter course name">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"
                      placeholder="Describe the course">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="duration">Duration</label>
            <input type="number" id="duration" name="duration"
                   value="{{ old('duration') }}" placeholder="Duration">
        </div>

        <div class="form-group">
            <label for="fee">Course Fee</label>
            <input type="number" step="0.01" id="fee" name="fee"
                   value="{{ old('fee') }}" placeholder="Enter course fee">
        </div>

        <div class="form-group">
            <label for="difficulty">Difficulty Level</label>
            <select id="difficulty" name="difficulty">
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}"
                        {{ old('difficulty') === $level ? 'selected' : '' }}>
                        {{ $level }}
                    </option>
                @endforeach
            </select>
        </div>

        <input type="hidden" name="is_active" value="0">

        <div class="form-group">
            <label>
                <input type="checkbox" id="is_active" name="is_active"
                       value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                Active Course
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Save Course</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection



@extends('layouts.app')

@section('title', 'Courses')
@section('heading', 'Course Management')

@section('content')
<div class="page-heading">
    <div>
        <h1>Courses</h1>
        <p>Search and manage your courses.</p>
    </div>

    <a href="{{ route('courses.create') }}" class="btn">
        + Add New Course
    </a>
</div>

<div class="panel">
    <div class="page-heading">
        <div>
            <h3>Course Directory</h3>
            <p>Search courses by their name.</p>
        </div>
    </div>

    <div class="form-group search-box">
        <input
            type="search"
            id="courseSearch"
            placeholder="Search courses..."
            autocomplete="off"
        >
    </div>

    <div id="courseError" class="alert alert-danger" hidden></div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="courseTableBody">
                @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }}</td>
                        <td>{{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}"
                               class="btn btn-secondary">View</a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="btn">Edit</a>

                            <form action="{{ route('courses.destroy', $course) }}"
                                  method="POST"
                                  class="inline-form"
                                  onsubmit="return confirm('Delete this course?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('courseSearch');
    const tableBody = document.getElementById('courseTableBody');
    const errorBox = document.getElementById('courseError');

    let debounceTimer;
    let controller;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function renderCourses(courses) {
        if (courses.length === 0) {
            tableBody.innerHTML =
                '<tr><td colspan="7">No courses found.</td></tr>';
            return;
        }

        tableBody.innerHTML = courses.map(course => `
            <tr>
                <td>${escapeHtml(course.id)}</td>
                <td>${escapeHtml(course.name)}</td>
                <td>${escapeHtml(course.duration)}</td>
                <td>${Number(course.fee || 0).toFixed(2)}</td>
                <td>${escapeHtml(course.difficulty)}</td>
                <td>${course.is_active ? 'Yes' : 'No'}</td>
                <td>
                    <a href="/courses/${encodeURIComponent(course.id)}"
                       class="btn btn-secondary">View</a>

                    <a href="/courses/${encodeURIComponent(course.id)}/edit"
                       class="btn">Edit</a>

                    <form action="/courses/${encodeURIComponent(course.id)}"
                          method="POST"
                          class="inline-form"
                          onsubmit="return confirm('Delete this course?')">
                        <input type="hidden" name="_token"
                               value="${escapeHtml(document.querySelector('meta[name=csrf-token]').content)}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        `).join('');
    }

    async function searchCourses() {
        if (controller) {
            controller.abort();
        }

        controller = new AbortController();
        const currentController = controller;

        errorBox.hidden = true;
        tableBody.innerHTML =
            '<tr><td colspan="7">Searching courses...</td></tr>';

        try {
            const response = await fetch(
                `{{ route('courses.search') }}?search=${encodeURIComponent(searchInput.value)}`,
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: currentController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Unable to search courses. Please try again.');
            }

            const courses = await response.json();

            if (currentController !== controller) return;

            renderCourses(courses);
        } catch (error) {
	    if (currentController !== controller) return;
            if (error.name === 'AbortError') return;

            errorBox.textContent = error.message;
            errorBox.hidden = false;
            tableBody.innerHTML =
                '<tr><td colspan="7">Could not load courses.</td></tr>';
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(searchCourses, 300);
    });
});
</script>
@endsection


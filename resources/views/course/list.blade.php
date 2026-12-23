
@extends('layouts.app')

@section('title', 'Courses')
@section('heading', 'Course Management')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">Courses</h1>
        <p class="mt-1 text-gray-600">Search and manage your courses.</p>
    </div>

    <a href="{{ route('courses.create') }}" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
        + Add New Course
    </a>
</div>

<div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
    <div class="mb-5">
        <div>
            <h3 class="text-lg font-semibold">Course Directory</h3>
            <p class="text-gray-600">Search courses by their name.</p>
        </div>
    </div>

    <div class="mb-5">
        <input
            type="search"
            id="courseSearch"
            placeholder="Search courses..."
            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" autocomplete="off"
        >
    </div>

    <div id="courseError" class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-700" hidden></div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[750px] text-left text-sm">
            <thead>
                <tr>
                    <th class="bg-gray-100 px-4 py-3 font-semibold text-gray-600">ID</th>
                    <th class="bg-gray-100 px-4 py-3 font-semibold text-gray-600">Course Name</th>
                    <th class="bg-gray-100 px-4 py-3 font-semibold text-gray-600">Duration</th>
                    <th class="bg-gray-100 px-4 py-3 font-semibold text-gray-600">Fee</th>
                    <th class="bg-gray-100 px-4 py-3 font-semibold text-gray-600">Difficulty</th>
                    <th class="bg-gray-100 px-4 py-3 font-semibold text-gray-600">Active</th>
                    <th class="bg-gray-100 px-4 py-3 font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody id="courseTableBody">
                @forelse($courses as $course)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }}</td>
                        <td>{{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}"
                               class="whitespace-nowrap rounded-md bg-gray-200 px-3 py-1.5 text-sm font-medium hover:bg-gray-300">View</a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="whitespace-nowrap rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Edit</a>

                            <form action="{{ route('courses.destroy', $course) }}"
                                  method="POST"
                                  class="inline-form"
                                  onsubmit="return confirm('Delete this course?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="whitespace-nowrap rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">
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
                       class="whitespace-nowrap rounded-md bg-gray-200 px-3 py-1.5 text-sm font-medium hover:bg-gray-300">View</a>

                    <a href="/courses/${encodeURIComponent(course.id)}/edit"
                       class="whitespace-nowrap rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Edit</a>

                    <form action="/courses/${encodeURIComponent(course.id)}"
                          method="POST"
                          class="inline-form"
                          onsubmit="return confirm('Delete this course?')">
                        <input type="hidden" name="_token"
                               value="${escapeHtml(document.querySelector('meta[name=csrf-token]').content)}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="whitespace-nowrap rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">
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


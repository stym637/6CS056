
@extends('layouts.app')

@section('title', 'Student Management')
@section('heading', 'Student Management')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold">Students</h1>
        <p class="mt-1 text-gray-600">Search, view and manage registered students.</p>
    </div>

    <a href="{{ route('students.create') }}" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
        + Add New Student
    </a>
</div>

<div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
    <div class="mb-5">
        <div>
            <h3 class="text-lg font-semibold">Student Directory</h3>
            <p class="text-gray-600">Search student records and navigate through pages.</p>
        </div>
    </div>

    <div class="mb-5">
        <input
            type="search"
            id="studentSearch"
            placeholder="Search by name, email or phone..."
            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" autocomplete="off"
        >
    </div>

    <div id="studentError" class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-700" hidden></div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[650px] text-left text-sm">
            <thead>
                <tr>
                    <th class="bg-gray-100 px-4 py-3 font-semibold text-gray-600">ID</th>
                    <th class="bg-gray-100 px-4 py-3 font-semibold text-gray-600">Student Name</th>
                    <th class="bg-gray-100 px-4 py-3 font-semibold text-gray-600">Email Address</th>
                    <th class="bg-gray-100 px-4 py-3 font-semibold text-gray-600">Phone Number</th>
                    <th class="bg-gray-100 px-4 py-3 font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>

            <tbody id="studentTableBody">
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td colspan="5">Loading students...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mt-5 flex items-center justify-between gap-4">
        <button type="button" id="previousPage"
                class="rounded-md bg-gray-200 px-3 py-2 text-sm font-medium hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50" disabled>
            Previous
        </button>

        <span id="pageLabel" class="text-sm font-medium text-gray-600">Page 1 of 1</span>

        <button type="button" id="nextPage"
                class="rounded-md bg-gray-200 px-3 py-2 text-sm font-medium hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50" disabled>
            Next
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('studentSearch');
    const tableBody = document.getElementById('studentTableBody');
    const errorBox = document.getElementById('studentError');
    const previousButton = document.getElementById('previousPage');
    const nextButton = document.getElementById('nextPage');
    const pageLabel = document.getElementById('pageLabel');

    let currentPage = 1;
    let lastPage = 1;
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

    function renderStudents(students) {
        if (students.length === 0) {
            tableBody.innerHTML =
                '<tr><td colspan="5">No students found.</td></tr>';
            return;
        }

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;

        tableBody.innerHTML = students.map(student => `
            <tr>
                <td>${escapeHtml(student.id)}</td>
                <td><strong>${escapeHtml(student.name)}</strong></td>
                <td>${escapeHtml(student.email)}</td>
                <td>${escapeHtml(student.phone)}</td>
                <td>
                    <a href="/students/${encodeURIComponent(student.id)}"
                       class="whitespace-nowrap rounded-md bg-gray-200 px-3 py-1.5 text-sm font-medium hover:bg-gray-300">View</a>

                    <a href="/students/${encodeURIComponent(student.id)}/edit"
                       class="whitespace-nowrap rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Edit</a>

                    <form action="/students/${encodeURIComponent(student.id)}"
                          method="POST"
                          class="inline-form"
                          onsubmit="return confirm('Are you sure you want to delete this student?')">
                        <input type="hidden" name="_token"
                               value="${escapeHtml(csrfToken)}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="whitespace-nowrap rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        `).join('');
    }

    function updatePagination() {
        pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
        previousButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= lastPage;
    }

    async function fetchStudents() {
        if (controller) {
            controller.abort();
        }

        controller = new AbortController();
        const currentController = controller;

        errorBox.hidden = true;
        tableBody.innerHTML =
            '<tr><td colspan="5">Loading students...</td></tr>';

        try {
            const params = new URLSearchParams({
                search: searchInput.value,
                page: currentPage
            });

            const response = await fetch(
                `{{ route('students.data') }}?${params.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: currentController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Unable to load students. Please try again.');
            }

            const result = await response.json();

            if (currentController !== controller) return;

            currentPage = result.current_page;
            lastPage = result.last_page;

            renderStudents(result.students);
            updatePagination();

        } catch (error) {
	     if (currentController !== controller) return;
            if (error.name === 'AbortError') return;

            errorBox.textContent = error.message;
            errorBox.hidden = false;

            tableBody.innerHTML =
                '<tr><td colspan="5">Could not load students.</td></tr>';
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function () {
            currentPage = 1;
            fetchStudents();
        }, 300);
    });

    previousButton.addEventListener('click', function () {
        if (currentPage > 1) {
            currentPage--;
            fetchStudents();
        }
    });

    nextButton.addEventListener('click', function () {
        if (currentPage < lastPage) {
            currentPage++;
            fetchStudents();
        }
    });

    fetchStudents();
});
</script>
@endsection


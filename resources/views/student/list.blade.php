
@extends('layouts.app')

@section('title', 'Student Management')
@section('heading', 'Student Management')

@section('content')
<div class="page-heading">
    <div>
        <h1>Students</h1>
        <p>Search, view and manage registered students.</p>
    </div>

    <a href="{{ route('students.create') }}" class="btn">
        + Add New Student
    </a>
</div>

<div class="panel">
    <div class="page-heading">
        <div>
            <h3>Student Directory</h3>
            <p>Search student records and navigate through pages.</p>
        </div>
    </div>

    <div class="form-group search-box">
        <input
            type="search"
            id="studentSearch"
            placeholder="Search by name, email or phone..."
            autocomplete="off"
        >
    </div>

    <div id="studentError" class="alert alert-danger" hidden></div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Email Address</th>
                    <th>Phone Number</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="studentTableBody">
                <tr>
                    <td colspan="5">Loading students...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <button type="button" id="previousPage"
                class="btn btn-secondary" disabled>
            Previous
        </button>

        <span id="pageLabel" class="page-label">Page 1 of 1</span>

        <button type="button" id="nextPage"
                class="btn btn-secondary" disabled>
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
                       class="btn btn-secondary">View</a>

                    <a href="/students/${encodeURIComponent(student.id)}/edit"
                       class="btn">Edit</a>

                    <form action="/students/${encodeURIComponent(student.id)}"
                          method="POST"
                          class="inline-form"
                          onsubmit="return confirm('Are you sure you want to delete this student?')">
                        <input type="hidden" name="_token"
                               value="${escapeHtml(csrfToken)}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger">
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


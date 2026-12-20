@extends('layouts.app')

@section('title', 'Course Management System')

@section('content')

<h1>Course Management System</h1>

<a href="{{ route('courses.create') }}">Add New Course</a>

<div>
    <label for="course-search">Search Courses</label><br>
    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
        autocomplete="off"
    >
</div>
<p id="course-search-status" role="status" aria-live="polite"></p>

<h2>Course List</h2>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>No.</th>
            <th>Name</th>
            <th>Description</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="course-results">
        @forelse($courses as $course)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->description }}</td>
                <td>{{ $course->duration }}</td>
                <td>{{ $course->fee }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                <td>
                    <a href="{{ route('courses.show', $course) }}">View</a>
                    <a href="{{ route('courses.edit', $course) }}">Edit</a>
                    <form action="{{ route('courses.destroy', $course) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Are you sure you want to delete this course?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">No courses found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection

@push('scripts')
<script>
    const courseSearchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    const courseSearchStatus = document.querySelector('#course-search-status');
    const courseSearchUrl = @json(route('courses.search'));
    const courseBaseUrl = @json(route('courses.index'));
    let courseSearchTimeout;
    let courseSearchController = null;

    function appendCourseCell(row, value) {
        const cell = document.createElement('td');
        cell.textContent = value ?? '';
        row.append(cell);
    }

    function buildTableRow(course, serialNumber) {
        const row = document.createElement('tr');
        appendCourseCell(row, serialNumber);
        appendCourseCell(row, course.name);
        appendCourseCell(row, course.description);
        appendCourseCell(row, course.duration);
        appendCourseCell(row, course.fee === null ? '' : `Rs. ${Number(course.fee).toFixed(2)}`);
        appendCourseCell(row, course.difficulty);
        appendCourseCell(row, course.is_active ? 'Active' : 'Inactive');

        const actions = document.createElement('td');
        const courseUrl = `${courseBaseUrl}/${encodeURIComponent(course.id)}`;

        const viewLink = document.createElement('a');
        viewLink.href = courseUrl;
        viewLink.textContent = 'View';
        actions.append(viewLink, document.createTextNode(' '));

        const editLink = document.createElement('a');
        editLink.href = `${courseUrl}/edit`;
        editLink.textContent = 'Edit';
        actions.append(editLink, document.createTextNode(' '));

        const form = document.createElement('form');
        form.action = courseUrl;
        form.method = 'POST';
        form.style.display = 'inline';
        form.addEventListener('submit', function (event) {
            if (!confirm('Are you sure you want to delete this course?')) {
                event.preventDefault();
            }
        });

        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = document.querySelector('meta[name="csrf-token"]').content;

        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';

        const deleteButton = document.createElement('button');
        deleteButton.type = 'submit';
        deleteButton.textContent = 'Delete';
        form.append(tokenInput, methodInput, deleteButton);
        actions.append(form);
        row.append(actions);

        return row;
    }

    function showCourseMessage(message) {
        courseResults.replaceChildren();
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = 8;
        cell.textContent = message;
        row.append(cell);
        courseResults.append(row);
    }

    async function searchCourses(search) {
        courseSearchController?.abort();
        const controller = new AbortController();
        courseSearchController = controller;
        const parameters = new URLSearchParams({ search });

        try {
            const response = await fetch(`${courseSearchUrl}?${parameters}`, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error(`Course search failed with status ${response.status}`);
            }

            const courses = await response.json();
            courseResults.replaceChildren();
            courseSearchStatus.textContent = '';

            if (courses.length === 0) {
                showCourseMessage('No courses found.');
                return;
            }

            courses.forEach((course, index) => {
                courseResults.append(buildTableRow(course, index + 1));
            });
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            showCourseMessage('Unable to search courses. Please try again.');
            courseSearchStatus.textContent = 'Course search failed.';
        } finally {
            if (courseSearchController === controller) {
                courseSearchController = null;
            }
        }
    }

    courseSearchInput.addEventListener('input', function () {
        clearTimeout(courseSearchTimeout);
        courseSearchController?.abort();
        courseSearchTimeout = setTimeout(() => {
            searchCourses(courseSearchInput.value.trim());
        }, 300);
    });
</script>
@endpush

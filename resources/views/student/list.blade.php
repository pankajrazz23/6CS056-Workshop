@extends('layouts.app')

@section('title', 'Student List')

@section('content')

<h1>Student Management</h1>

<a href="{{ route('students.create') }}">+ Add New Student</a>

<hr>

<h2>All Students</h2>

<label for="student-search">Search Students</label><br>
<input
    type="search"
    id="student-search"
    placeholder="Search students..."
    autocomplete="off"
>
<p id="student-status" role="status" aria-live="polite"></p>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>No.</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Date of Birth</th>
            <th>Age</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="student-table-body"></tbody>
</table>

<div id="student-pagination">
    <button type="button" id="student-previous" disabled>Previous</button>
    <span id="student-page">Page 1 of 1</span>
    <button type="button" id="student-next" disabled>Next</button>
</div>

@endsection

@push('scripts')
<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;

    const studentSearch = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const studentStatus = document.querySelector('#student-status');
    const studentDataUrl = @json(route('students.data'));
    const studentBaseUrl = @json(route('students.index'));
    let studentSearchTimeout;

    function appendStudentCell(row, value) {
        const cell = document.createElement('td');
        cell.textContent = value ?? '';
        row.append(cell);
    }

    function buildStudentRow(student, index, page, perPage) {
        const row = document.createElement('tr');
        appendStudentCell(row, (page - 1) * perPage + index + 1);
        appendStudentCell(row, student.name);
        appendStudentCell(row, student.email);
        appendStudentCell(row, student.phone);
        appendStudentCell(row, student.date_of_birth || 'N/A');
        appendStudentCell(row, student.age ?? 'N/A');

        const actions = document.createElement('td');
        const studentUrl = `${studentBaseUrl}/${encodeURIComponent(student.id)}`;

        const viewLink = document.createElement('a');
        viewLink.href = studentUrl;
        viewLink.textContent = 'View';
        actions.append(viewLink, document.createTextNode(' | '));

        const editLink = document.createElement('a');
        editLink.href = `${studentUrl}/edit`;
        editLink.textContent = 'Edit';
        actions.append(editLink, document.createTextNode(' | '));

        const form = document.createElement('form');
        form.action = studentUrl;
        form.method = 'POST';
        form.style.display = 'inline';
        form.addEventListener('submit', function (event) {
            if (!confirm('Are you sure you want to delete this student?')) {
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

    function renderStudents(students, page, perPage) {
        studentTableBody.replaceChildren();

        if (students.length === 0) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 7;
            cell.textContent = 'No students found.';
            row.append(cell);
            studentTableBody.append(row);
            return;
        }

        students.forEach((student, index) => {
            studentTableBody.append(buildStudentRow(student, index, page, perPage));
        });
    }

    function updateStudentPagination(page, lastPage) {
        document.querySelector('#student-previous').disabled = page === 1;
        document.querySelector('#student-next').disabled = page === lastPage;
        document.querySelector('#student-page').textContent = `Page ${page} of ${lastPage}`;
    }

    async function loadStudents(page = 1) {
        studentController?.abort();
        const controller = new AbortController();
        studentController = controller;

        const parameters = new URLSearchParams({ page: String(page) });
        const search = studentSearch.value.trim();

        if (search !== '') {
            parameters.set('search', search);
        }

        try {
            const response = await fetch(`${studentDataUrl}?${parameters}`, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error(`Student request failed with status ${response.status}`);
            }

            const data = await response.json();
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            renderStudents(data.students, data.current_page, data.per_page);
            updateStudentPagination(currentStudentPage, lastStudentPage);
            studentStatus.textContent = '';
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            studentStatus.textContent = 'Unable to load students. Please try again.';
        } finally {
            if (studentController === controller) {
                studentController = null;
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentController?.abort();
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    });
</script>
@endpush

@extends('layouts.app')

@section('title', 'Student List')

@section('content')

<div class="space-y-6">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Training Institute</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Students</h1>
            <p class="mt-2 text-sm text-slate-600">Manage student profiles and contact information.</p>
        </div>
        <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200" href="{{ route('students.create') }}">+ Add Student</a>
    </header>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Student Directory</h2>
                <p class="mt-1 text-sm text-slate-500">Search, view, and update student records.</p>
            </div>
            <div class="w-full sm:max-w-xs">
                <label class="mb-1.5 block text-sm font-medium text-slate-700" for="student-search">Search students</label>
                <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" type="search" id="student-search" placeholder="Search students..." autocomplete="off">
            </div>
        </div>
        <p class="min-h-6 px-4 pt-2 text-sm text-rose-600 sm:px-6" id="student-status" role="status" aria-live="polite"></p>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">No.</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Email</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Phone</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Date of Birth</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Age</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold" scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body"></tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 border-t border-slate-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6" id="student-pagination">
            <span class="text-sm text-slate-500" id="student-page">Page 1 of 1</span>
            <div class="flex gap-2">
                <button class="inline-flex min-h-10 items-center justify-center rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50" type="button" id="student-previous" disabled>Previous</button>
                <button class="inline-flex min-h-10 items-center justify-center rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50" type="button" id="student-next" disabled>Next</button>
            </div>
        </div>
    </section>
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
        cell.className = 'whitespace-nowrap px-4 py-3';
        cell.textContent = value ?? '';
        row.append(cell);
    }

    function buildStudentRow(student, index, page, perPage) {
        const row = document.createElement('tr');
        row.className = 'transition-colors hover:bg-slate-50';
        appendStudentCell(row, (page - 1) * perPage + index + 1);
        appendStudentCell(row, student.name);
        appendStudentCell(row, student.email);
        appendStudentCell(row, student.phone);
        appendStudentCell(row, student.date_of_birth || 'N/A');
        appendStudentCell(row, student.age ?? 'N/A');

        const actions = document.createElement('td');
        actions.className = 'whitespace-nowrap px-4 py-3';
        const studentUrl = `${studentBaseUrl}/${encodeURIComponent(student.id)}`;

        const viewLink = document.createElement('a');
        viewLink.className = 'mr-3 font-medium text-indigo-600 hover:text-indigo-800';
        viewLink.href = studentUrl;
        viewLink.textContent = 'View';
        actions.append(viewLink);

        const editLink = document.createElement('a');
        editLink.className = 'mr-3 font-medium text-indigo-600 hover:text-indigo-800';
        editLink.href = `${studentUrl}/edit`;
        editLink.textContent = 'Edit';
        actions.append(editLink);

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
        deleteButton.className = 'font-medium text-rose-600 hover:text-rose-800';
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
            row.className = 'hover:bg-slate-50';
            const cell = document.createElement('td');
            cell.className = 'px-4 py-10 text-center text-slate-500';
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

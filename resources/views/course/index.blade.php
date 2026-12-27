@extends('layouts.app')

@section('title', 'Course Management System')

@section('content')

<div class="space-y-6">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Training Institute</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Courses</h1>
            <p class="mt-2 text-sm text-slate-600">Manage your course catalog and keep program details up to date.</p>
        </div>
        <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200" href="{{ route('courses.create') }}">+ Add Course</a>
    </header>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Course List</h2>
                <p class="mt-1 text-sm text-slate-500">Search and manage courses in your catalog.</p>
            </div>
            <div class="w-full sm:max-w-xs">
                <label class="mb-1.5 block text-sm font-medium text-slate-700" for="course-search">Search courses</label>
                <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" type="search" id="course-search" placeholder="Search by course name..." autocomplete="off">
            </div>
        </div>
        <p class="px-4 pt-3 text-sm text-rose-600 sm:px-6" id="course-search-status" role="status" aria-live="polite"></p>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold" scope="col">No.</th>
                        <th class="px-4 py-3 font-semibold" scope="col">Name</th>
                        <th class="px-4 py-3 font-semibold" scope="col">Description</th>
                        <th class="px-4 py-3 font-semibold" scope="col">Duration</th>
                        <th class="px-4 py-3 font-semibold" scope="col">Fee</th>
                        <th class="px-4 py-3 font-semibold" scope="col">Difficulty</th>
                        <th class="px-4 py-3 font-semibold" scope="col">Status</th>
                        <th class="px-4 py-3 font-semibold" scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 [&>tr>td:first-child]:whitespace-nowrap [&>tr>td:first-child]:px-4 [&>tr>td:first-child]:py-3" id="course-results">
                    @forelse($courses as $course)
                        <tr class="transition-colors hover:bg-slate-50">
                            <td>{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">{{ $course->name }}</td>
                            <td class="max-w-xs truncate px-4 py-3">{{ $course->description }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->fee }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <a class="font-medium text-indigo-600 hover:text-indigo-800" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="ml-3 font-medium text-indigo-600 hover:text-indigo-800" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form class="ml-3 inline" action="{{ route('courses.destroy', $course) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="font-medium text-rose-600 hover:text-rose-800" type="submit" onclick="return confirm('Are you sure you want to delete this course?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-10 text-center text-slate-500" colspan="8">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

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

    function appendCourseCell(row, value, className = 'whitespace-nowrap px-4 py-3') {
        const cell = document.createElement('td');

        if (className !== '') {
            cell.className = className;
        }

        cell.textContent = value ?? '';
        row.append(cell);
    }

    function buildTableRow(course, serialNumber) {
        const row = document.createElement('tr');
        row.className = 'transition-colors hover:bg-slate-50';
        appendCourseCell(row, serialNumber, '');
        appendCourseCell(row, course.name);
        appendCourseCell(row, course.description);
        appendCourseCell(row, course.duration);
        appendCourseCell(row, course.fee === null ? '' : `Rs. ${Number(course.fee).toFixed(2)}`);
        appendCourseCell(row, course.difficulty);
        appendCourseCell(row, course.is_active ? 'Active' : 'Inactive');

        const actions = document.createElement('td');
        actions.className = 'whitespace-nowrap px-4 py-3';
        const courseUrl = `${courseBaseUrl}/${encodeURIComponent(course.id)}`;

        const viewLink = document.createElement('a');
        viewLink.className = 'font-medium text-indigo-600 hover:text-indigo-800';
        viewLink.href = courseUrl;
        viewLink.textContent = 'View';
        actions.append(viewLink);

        const editLink = document.createElement('a');
        editLink.className = 'ml-3 font-medium text-indigo-600 hover:text-indigo-800';
        editLink.href = `${courseUrl}/edit`;
        editLink.textContent = 'Edit';
        actions.append(editLink);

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
        deleteButton.className = 'font-medium text-rose-600 hover:text-rose-800';
        deleteButton.type = 'submit';
        deleteButton.textContent = 'Delete';
        form.className = 'ml-3 inline';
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

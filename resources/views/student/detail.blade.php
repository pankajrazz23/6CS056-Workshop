
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="mx-auto max-w-4xl space-y-6">
    <header>
        <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Student management</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Student Details</h1>
        <p class="mt-2 text-sm text-slate-600">Review the student profile and contact details.</p>
    </header>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Name</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $student->name }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Student ID</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $student->id }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Email</dt>
                <dd class="mt-1 break-all font-semibold text-slate-900">{{ $student->email }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Phone</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $student->phone }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Address</dt>
                <dd class="mt-1 whitespace-pre-line text-slate-900">{{ $student->address ?? 'N/A' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Date of Birth</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $student->date_of_birth?->format('Y-m-d') ?? 'N/A' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Age</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $student->age ?? 'N/A' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
            <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" href="{{ route('students.index') }}">Back to Students</a>
            <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200" href="{{ route('students.edit', $student) }}">Edit Student</a>
        </div>
    </section>
</div>

@endsection

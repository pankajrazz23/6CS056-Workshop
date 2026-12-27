@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="mx-auto max-w-4xl space-y-6">
    <header>
        <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Course management</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Course Details</h1>
        <p class="mt-2 text-sm text-slate-600">Review the information for {{ $course->name }}.</p>
    </header>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Course Name</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $course->name }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Course ID</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $course->id }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Description</dt>
                <dd class="mt-1 whitespace-pre-line text-slate-900">{{ $course->description ?? 'N/A' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Duration</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $course->duration ?? 'N/A' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Fee</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $course->fee !== null ? number_format((float) $course->fee, 2) : 'N/A' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Difficulty</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $course->difficulty }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4">
                <dt class="text-sm font-medium text-slate-500">Status</dt>
                <dd class="mt-1 font-semibold {{ $course->is_active ? 'text-emerald-700' : 'text-slate-600' }}">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
            </div>
            <div class="rounded-lg bg-slate-50 p-4 sm:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Owner</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $course->user?->name ?? 'N/A' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
            <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" href="{{ route('courses.index') }}">Back to Courses</a>
            <div class="flex flex-col gap-3 sm:flex-row">
                <form action="{{ route('courses.destroy', $course) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="inline-flex min-h-11 w-full items-center justify-center rounded-md border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50 sm:w-auto" type="submit" onclick="return confirm('Are you sure you want to delete this course?')">Delete Course</button>
                </form>
                <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200" href="{{ route('courses.edit', $course) }}">Edit Course</a>
            </div>
        </div>
    </section>
</div>

@endsection
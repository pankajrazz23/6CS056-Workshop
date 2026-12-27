
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="mx-auto max-w-3xl">
    <header class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Course management</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Edit Course</h1>
        <p class="mt-2 text-sm text-slate-600">Update the information for {{ $course->name }}.</p>
    </header>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        @include('partials.errors')

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700" for="name">Course Name</label>

                <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" type="text" id="name" name="name" value="{{ old('name', $course->name) }}">
                @error('name') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700" for="description">Description</label>

                <textarea class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" id="description" name="description" rows="4">{{ old('description', $course->description) }}</textarea>
                @error('description') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700" for="duration">Duration</label>

                    <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" type="text" id="duration" name="duration" value="{{ old('duration', $course->duration) }}">
                    @error('duration') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700" for="fee">Course Fee</label>

                    <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" type="number" id="fee" name="fee" step="0.01" min="0" value="{{ old('fee', $course->fee) }}">
                    @error('fee') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700" for="difficulty">Difficulty</label>

                <select class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" id="difficulty" name="difficulty">
                    @foreach(['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>{{ $level }}</option>
                    @endforeach
                </select>
                @error('difficulty') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input class="size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
                <label class="text-sm font-medium text-slate-700" for="is_active">Active Course</label>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" href="{{ route('courses.index') }}">Cancel</a>
                <button class="inline-flex min-h-11 items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200" type="submit">Update Course</button>
            </div>
        </form>
    </section>
</div>

@endsection

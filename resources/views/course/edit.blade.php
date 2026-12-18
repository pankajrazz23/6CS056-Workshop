
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<h1>Edit Course</h1>

@include('partials.errors')

<form action="{{ route('courses.update', $course) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div>
        <label for="name">Course Name:</label><br>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $course->name) }}"
        >
    </div>

    <br>

    <div>
        <label for="description">Description:</label><br>

        <textarea
            id="description"
            name="description"
        >{{ old('description', $course->description) }}</textarea>
    </div>

    <br>

    <div>
        <label for="duration">Duration:</label><br>

        <input
            type="text"
            id="duration"
            name="duration"
            value="{{ old('duration', $course->duration) }}"
        >
    </div>

    <br>

    <div>
        <label for="fee">Course Fee:</label><br>

        <input
            type="number"
            id="fee"
            name="fee"
            step="0.01"
            min="0"
            value="{{ old('fee', $course->fee) }}"
        >
    </div>

    <br>

    <div>
        <label for="difficulty">Difficulty:</label><br>

        <select id="difficulty" name="difficulty">

            @foreach(['Easy', 'Medium', 'Hard'] as $level)

                <option
                    value="{{ $level }}"
                    {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}
                >
                    {{ $level }}
                </option>

            @endforeach

        </select>
    </div>

    <br>

    <div>

        <input type="hidden" name="is_active" value="0">

        <input
            type="checkbox"
            id="is_active"
            name="is_active"
            value="1"
            {{ old('is_active', $course->is_active) ? 'checked' : '' }}
        >

        <label for="is_active">Active Course</label>

    </div>

    <br>

    <button type="submit">Update Course</button>

</form>

<br>

<a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection

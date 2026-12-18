
@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

<h1>Add New Course</h1>

@include('partials.errors')

<form action="{{ route('courses.store') }}" method="POST">

    @csrf

    <div>
        <label for="name">Course Name:</label><br>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
        >
    </div>

    <br>

    <div>
        <label for="description">Description:</label><br>

        <textarea
            id="description"
            name="description"
        >{{ old('description') }}</textarea>
    </div>

    <br>

    <div>
        <label for="duration">Duration:</label><br>

        <input
            type="text"
            id="duration"
            name="duration"
            value="{{ old('duration') }}"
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
            value="{{ old('fee') }}"
        >
    </div>

    <br>

    <div>
        <label for="difficulty">Difficulty:</label><br>

        <select id="difficulty" name="difficulty">

            <option value="">Select Difficulty</option>

            @foreach(['Easy', 'Medium', 'Hard'] as $level)

                <option
                    value="{{ $level }}"
                    {{ old('difficulty') === $level ? 'selected' : '' }}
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
            {{ old('is_active', '1') == '1' ? 'checked' : '' }}
        >

        <label for="is_active">Active Course</label>

    </div>

    <br>

    <button type="submit">Save Course</button>

</form>

<br>

<a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection


@extends('layouts.app')

@section('title', 'Course List')

@section('content')

<h1>Course Management</h1>

<a href="{{ route('courses.create') }}">+ Add New Course</a>

<hr>

<h2>All Courses</h2>

@if($courses->count() > 0)

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($courses as $course)
        <tr>
            <td>{{ $course->id }}</td>
            <td>{{ $course->name }}</td>
            <td>{{ $course->description }}</td>
            <td>{{ $course->duration }}</td>
            <td>{{ $course->fee }}</td>
            <td>{{ $course->difficulty }}</td>
            <td>
                <a href="{{ route('courses.show', $course->id) }}">View</a>
                |
                <a href="{{ route('courses.edit', $course->id) }}">Edit</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@else

<p>No courses found.</p>

@endif

@endsection

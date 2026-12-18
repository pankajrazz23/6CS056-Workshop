
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<h1>Course Details</h1>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>ID</th>
        <td>{{ $course->id }}</td>
    </tr>

    <tr>
        <th>Course Name</th>
        <td>{{ $course->name }}</td>
    </tr>

    <tr>
        <th>Description</th>
        <td>{{ $course->description ?? 'N/A' }}</td>
    </tr>

    <tr>
        <th>Duration</th>
        <td>{{ $course->duration }}</td>
    </tr>

    <tr>
        <th>Fee</th>
        <td>{{ number_format((float) $course->fee, 2) }}</td>
    </tr>

    <tr>
        <th>Difficulty</th>
        <td>{{ $course->difficulty }}</td>
    </tr>

    <tr>
        <th>Status</th>
        <td>
            {{ $course->is_active ? 'Active' : 'Inactive' }}
        </td>
    </tr>

</table>

<br>

<a href="{{ route('courses.edit', $course) }}">Edit Course</a>

<br><br>

<a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection

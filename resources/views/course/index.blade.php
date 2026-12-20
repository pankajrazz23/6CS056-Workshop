
@extends('layouts.app')

@section('title', 'Course Management System')

@section('content')

    <h1>Course Management System</h1>

    <a href="{{ route('courses.create') }}">Add New Course</a>

    <h2>Course List</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>No.</th>
            <th>Name</th>
            <th>Description</th>
            <th>Difficulty</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        @forelse($courses as $course)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->description }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                <td>
                    <a href="{{ route('courses.show', $course->id) }}">View</a>
                    <a href="{{ route('courses.edit', $course->id) }}">Edit</a>
                    <form action="{{ route('courses.destroy', $course) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Are you sure you want to delete this course?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No courses found.</td>
            </tr>
        @endforelse
    </table>

@endsection

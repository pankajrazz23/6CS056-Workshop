
@extends('layouts.app')

@section('title', 'Student List')

@section('content')

<h1>Student Management</h1>

<a href="{{ route('students.create') }}">+ Add New Student</a>

<hr>

<h2>All Students</h2>

@if($students->count() > 0)

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>No.</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Date of Birth</th>
            <th>Age</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($students as $student)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone }}</td>
            <td>{{ $student->date_of_birth?->format('Y-m-d') ?? 'N/A' }}</td>
            <td>{{ $student->age ?? 'N/A' }}</td>

            <td>
                <a href="{{ route('students.show', $student) }}">
                    View
                </a>

                |

                <a href="{{ route('students.edit', $student) }}">
                    Edit
                </a>

                |

                <form action="{{ route('students.destroy', $student) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        onclick="return confirm('Are you sure you want to delete this student?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@else

<p>No students found.</p>

@endif

@endsection

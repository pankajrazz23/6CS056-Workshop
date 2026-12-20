
<!DOCTYPE html>
<html>
<head>
    <title>Course Management System</title>
</head>
<body>

    <h1>Course Management System</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div style="color: green; margin: 10px 0;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div style="color: red; margin: 10px 0;">
            {{ session('error') }}
        </div>
    @endif

    {{-- Add New Course --}}
    <a href="{{ route('courses.create') }}">
        Add New Course
    </a>

    <h2>Course List</h2>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->description }}</td>
                    <td>{{ $course->difficulty }}</td>

                    <td>
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </td>

                    {{-- View, Edit and Delete --}}
                    <td>
                        <a href="{{ route('courses.show', $course->id) }}">
                            View
                        </a>

                        |

                        <a href="{{ route('courses.edit', $course->id) }}">
                            Edit
                        </a>

                        |

                        <form
                            action="{{ route('courses.destroy', $course->id) }}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Are you sure you want to delete this course?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        No courses found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

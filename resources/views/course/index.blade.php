
<!DOCTYPE html>
<html>
<head>
    <title>Course Management System</title>
</head>
<body>

    <h1>Course Management System</h1>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('courses.create') }}">Add New Course</a>

    <h2>Course List</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Difficulty</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->description }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                <td>
                    <a href="{{ route('courses.show', $course->id) }}">View</a>
                    <a href="{{ route('courses.edit', $course->id) }}">Edit</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No courses found.</td>
            </tr>
        @endforelse
    </table>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
</head>
<body>
    <x-navbar />

    <h1>Courses</h1>
    <p>Logged in as: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</p>

    <a href="{{ url('/courses/create') }}">+ Create New Course</a>

    @if ($courses->isEmpty())
        <p>No courses found.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0" style="margin-top: 16px;">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Owner</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($courses as $course)
                    <tr>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->title }}</td>
                        <td>{{ $course->description }}</td>
                        <td>{{ $course->user->name ?? 'N/A' }} (ID: {{ $course->user_id }})</td>
                        <td>
                            <a href="{{ url('/courses/' . $course->id) }}">View</a> |
                            <a href="{{ url('/courses/' . $course->id . '/edit') }}">Edit</a> |
                            <form method="POST" action="{{ url('/courses/' . $course->id) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this course?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
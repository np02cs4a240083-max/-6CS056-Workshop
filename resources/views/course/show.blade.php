<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Details</title>
</head>
<body>
    <x-navbar />

    <h1>{{ $course->title }} ({{ $course->code }})</h1>
    <p><strong>Description:</strong> {{ $course->description ?? 'No description provided.' }}</p>
    <p><strong>Owner:</strong> {{ $course->user->name ?? 'N/A' }} (User ID: {{ $course->user_id }})</p>

    <a href="{{ url('/courses/' . $course->id . '/edit') }}">Edit Course</a> |
    <a href="{{ url('/courses') }}">Back to Courses</a>
</body>
</html>
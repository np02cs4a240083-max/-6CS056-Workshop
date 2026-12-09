<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
</head>
<body>
    <x-navbar />

    <h1>Edit Course</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('/courses/' . $course->id) }}">
        @csrf
        @method('PUT')

        <div>
            <label for="code">Course Code</label>
            <input type="text" id="code" name="code" value="{{ old('code', $course->code) }}" required>
        </div>

        <div>
            <label for="title">Course Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $course->title) }}" required>
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>
        </div>

        <button type="submit">Update Course</button>
    </form>

    <p><a href="{{ url('/courses') }}">Back to Courses</a></p>
</body>
</html>
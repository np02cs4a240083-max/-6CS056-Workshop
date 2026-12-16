@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>

    <p><a href="{{ route('courses.create') }}">Create Course</a></p>

    <div class="form-group" style="margin-bottom: 12px;">
        <label for="course-search">Search Courses:</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course title or code..."
        >
    </div>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Title</th>
                <th>Description</th>
                <th>Owner</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->title }}</td>
                    <td>{{ $course->description }}</td>
                    <td>{{ $course->user ? $course->user->name . ' (ID: ' . $course->user_id . ')' : 'ID: ' . $course->user_id }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a> |
                        <a href="{{ route('courses.edit', $course) }}">Edit</a> |
                        <form
                            action="{{ route('courses.destroy', $course) }}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout = null;
        let courseAbortController = null;

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const ownerText = course.user
                ? `${course.user.name} (ID: ${course.user_id})`
                : `ID: ${course.user_id}`;

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${course.code}</td>
                    <td>${course.title}</td>
                    <td>${course.description ?? ''}</td>
                    <td>${ownerText}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a> |
                        <a href="/courses/${course.id}/edit">Edit</a> |
                        <form
                            action="/courses/${course.id}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                        >
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseAbortController) {
                courseAbortController.abort();
            }
            courseAbortController = new AbortController();

            try {
                const params = new URLSearchParams({ search });
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    signal: courseAbortController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="6">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error(error);
                courseResults.innerHTML = '<tr><td colspan="6">Error loading courses. Please try again.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const term = this.value;
            searchTimeout = setTimeout(() => {
                searchCourses(term);
            }, 300);
        });
    </script>
@endsection
<x-layouts.app>
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Course</h1>
            <p class="mt-1 text-sm text-gray-600">Update the course information.</p>
        </div>

        <form method="POST" action="{{ route('courses.update', $course) }}" class="space-y-5">
            @csrf
            @method('PUT')
            <x-form-input name="title" label="Course Title" :value="$course->title" required />
            <x-form-input name="code" label="Course Code" :value="$course->code" required />
            <x-form-textarea name="description" label="Description" :value="$course->description" />

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Update Course</button>
            </div>
        </form>
    </div>
</x-layouts.app>
<x-layouts.app>
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Add Course</h1>
            <p class="mt-1 text-sm text-gray-600">Fill in the details below to create a new course.</p>
        </div>

        <form method="POST" action="{{ route('courses.store') }}" class="space-y-5">
            @csrf

            <x-form-input name="title" label="Course Title" placeholder="e.g. Web Development" required />

            <x-form-input name="code" label="Course Code" placeholder="e.g. WD-101" />

            <x-form-textarea name="description" label="Description" placeholder="Enter a short course description..." />

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Save Course
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
<x-layouts.app>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Manage all courses offered by the training institute.</p>
        </div>

        <a
            href="{{ route('courses.create') }}"
            class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
        >
            Add Course
        </a>
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold text-gray-700 sm:px-6">Title</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold text-gray-700 sm:px-6">Code</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold text-gray-700 sm:px-6">Owner</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-700 sm:px-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($courses as $course)
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900 sm:px-6">
                                {{ $course->title }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600 sm:px-6">
                                {{ $course->code ?? '—' }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600 sm:px-6">
                                {{ $course->user->name ?? '—' }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right sm:px-6">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('courses.show', $course) }}"
                                        class="inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50"
                                    >
                                        View
                                    </a>
                                    <a
                                        href="{{ route('courses.edit', $course) }}"
                                        class="inline-flex cursor-pointer items-center rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-blue-700"
                                    >
                                        Edit
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('courses.destroy', $course) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this course?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex cursor-pointer items-center rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-red-700"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-500 sm:px-6">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($courses, 'links') && $courses->hasPages())
            <div class="border-t border-gray-200 px-4 py-3 sm:px-6">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
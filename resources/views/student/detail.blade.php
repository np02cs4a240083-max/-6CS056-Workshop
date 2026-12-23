<x-layouts.app>
    <div class="mx-auto w-full max-w-3xl">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
            <div class="flex flex-col gap-2 sm:flex-row">
                <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Back</a>
                <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit Student</a>
            </div>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div><dt class="text-sm text-gray-500">Name</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->name }}</dd></div>
                <div><dt class="text-sm text-gray-500">Email</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->email }}</dd></div>
                <div><dt class="text-sm text-gray-500">Phone</dt><dd class="mt-1 font-medium text-gray-900">{{ $student->phone ?: 'Not provided' }}</dd></div>
                <div><dt class="text-sm text-gray-500">Date of Birth</dt><dd class="mt-1 font-medium text-gray-900">{{ $student->date_of_birth ? $student->date_of_birth->format('d M Y') : 'Not provided' }}</dd></div>
                <div class="md:col-span-2"><dt class="text-sm text-gray-500">Address</dt><dd class="mt-1 text-gray-900">{{ $student->address ?: 'Not provided' }}</dd></div>
            </dl>
        </div>
    </div>
</x-layouts.app>
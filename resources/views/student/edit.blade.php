<x-layouts.app>
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Student</h1>
            <p class="mt-1 text-sm text-gray-600">Update student information.</p>
        </div>
        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <x-form-input name="name" label="Full Name" :value="$student->name" required />
            <x-form-input name="email" label="Email Address" type="email" :value="$student->email" required />
            <x-form-input name="phone" label="Phone Number" :value="$student->phone" />
            <x-form-textarea name="address" label="Address" :value="$student->address" />
            <x-form-input name="date_of_birth" label="Date of Birth" type="date" :value="$student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : ''" />
            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Update Student</button>
            </div>
        </form>
    </div>
</x-layouts.app>
<x-layouts.app>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Search and manage registered students.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Add Student</a>
    </div>

    <div class="mb-4">
        <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search students</label>
        <input type="search" id="student-search" placeholder="Search by name, email, or phone" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 font-semibold text-gray-700 sm:px-6">ID</th>
                        <th class="px-4 py-3 font-semibold text-gray-700 sm:px-6">Name</th>
                        <th class="px-4 py-3 font-semibold text-gray-700 sm:px-6">Email</th>
                        <th class="px-4 py-3 font-semibold text-gray-700 sm:px-6">Phone</th>
                        <th class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-700 sm:px-6">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200"></tbody>
            </table>
        </div>
        <div id="student-pagination" class="flex items-center justify-between border-t border-gray-200 px-4 py-3 sm:px-6">
            <button type="button" id="student-previous" disabled class="inline-flex cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 disabled:cursor-not-allowed disabled:opacity-50 hover:bg-gray-50">Previous</button>
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <button type="button" id="student-next" class="inline-flex cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 disabled:cursor-not-allowed disabled:opacity-50 hover:bg-gray-50">Next</button>
        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        function renderStudents(data) {
            if (!data.students || data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500 sm:px-6">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="transition hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600 sm:px-6">${student.id}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900 sm:px-6">${student.name}</td>
                        <td class="px-4 py-3 text-gray-600 sm:px-6">${student.email}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600 sm:px-6">${student.phone || '—'}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right sm:px-6">
                            <div class="inline-flex items-center gap-2">
                            <a href="/students/${student.id}" class="inline-flex rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">View</a>
                            <a href="/students/${student.id}/edit" class="inline-flex rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700">Edit</a>
                            <form
                                action="/students/${student.id}"
                                method="POST"
                                class="inline"
                                onsubmit="return confirm('Are you sure you want to delete this student?')"
                            >
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="inline-flex cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Delete</button>
                            </form>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentPage === 1;
            nextButton.disabled = currentPage === lastPage;
            pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const search = document.querySelector('#student-search').value;
            const params = new URLSearchParams({ page });
            if (search.trim() !== '') {
                params.append('search', search);
            }

            try {
                const response = await fetch(`/students/data?${params.toString()}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const data = await response.json();
                document.querySelector('#student-table-body').innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error(error);
                document.querySelector('#student-table-body').innerHTML =
                    '<tr><td colspan="5">Error loading student data. Please try again.</td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>
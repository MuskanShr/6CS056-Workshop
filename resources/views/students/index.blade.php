@extends('layouts.app')
@section('title', 'Students')

@section('content')

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-2xl font-bold text-gray-800">Students</h1>

    <a href="{{ route('students.create') }}"
       class="rounded-lg bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700">
        + Add Student
    </a>
</div>

<div class="mb-6">
    <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">
        Search Students
    </label>

    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
    >
</div>

<div id="student-error"
     class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700"
     hidden>
</div>

<div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Phone</th>
                <th class="px-4 py-3">Date of birth</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body" class="divide-y divide-gray-200 text-gray-700">
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                    Loading students...
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div id="student-pagination"
     class="mt-5 flex flex-wrap items-center justify-between gap-4">

    <button
        type="button"
        id="student-previous"
        class="rounded-lg border border-blue-600 px-4 py-2 font-medium text-blue-600 hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-40"
        disabled
    >
        Previous
    </button>

    <span id="student-page" class="text-sm font-medium text-gray-600">
        Page 1
    </span>

    <button
        type="button"
        id="student-next"
        class="rounded-lg border border-blue-600 px-4 py-2 font-medium text-blue-600 hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-40"
        disabled
    >
        Next
    </button>
</div>

<script>
    const studentSearch = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const studentError = document.querySelector('#student-error');

    const previousButton = document.querySelector('#student-previous');
    const nextButton = document.querySelector('#student-next');
    const pageLabel = document.querySelector('#student-page');

    const dataUrl = @json(route('students.data'));
    const studentsUrl = @json(url('/students'));
    const csrfToken = @json(csrf_token());

    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = String(value ?? '');
        return element.innerHTML;
    }

    function renderStudents(data) {

        if (data.students.length === 0) {
            return `
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                        No students found.
                    </td>
                </tr>
            `;
        }

        let rows = '';

        data.students.forEach(student => {

            const id = encodeURIComponent(student.id);

            rows += `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">${escapeHtml(student.id)}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3">${escapeHtml(student.email)}</td>
                    <td class="px-4 py-3">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-3">
                        ${escapeHtml(
                            String(student.date_of_birth ?? '').substring(0, 10)
                        )}
                    </td>

                    <td class="px-4 py-3">
                        <div class="flex flex-wrap justify-end gap-2">

                            <a href="${studentsUrl}/${id}"
                               class="rounded-md bg-blue-100 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-200">
                                View
                            </a>

                            <a href="${studentsUrl}/${id}/edit"
                               class="rounded-md bg-yellow-100 px-3 py-1.5 text-xs font-medium text-yellow-700 hover:bg-yellow-200">
                                Edit
                            </a>

                            <form action="${studentsUrl}/${id}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Delete this student?');">

                                <input type="hidden"
                                       name="_token"
                                       value="${csrfToken}">

                                <input type="hidden"
                                       name="_method"
                                       value="DELETE">

                                <button type="submit"
                                        class="rounded-md bg-red-100 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-200">
                                    Delete
                                </button>

                            </form>
                        </div>
                    </td>
                </tr>
            `;
        });

        return rows;
    }

    function updateStudentPagination(
        currentStudentPage,
        lastStudentPage
    ) {

        previousButton.disabled =
            currentStudentPage <= 1;

        nextButton.disabled =
            currentStudentPage >= lastStudentPage;

        pageLabel.textContent =
            `Page ${currentStudentPage} of ${lastStudentPage}`;
    }

    async function loadStudents(page = 1) {

        if (studentController) {
            studentController.abort();
        }

        const controller = new AbortController();
        studentController = controller;

        studentError.hidden = true;

        previousButton.disabled = true;
        nextButton.disabled = true;

        const search = studentSearch.value.trim();

        const params = new URLSearchParams({
            search: search,
            page: page
        });

        try {

            const response = await fetch(
                `${dataUrl}?${params.toString()}`,
                {
                    signal: controller.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error(
                    `HTTP error: ${response.status}`
                );
            }

            const data = await response.json();

            if (controller.signal.aborted) {
                return;
            }

            studentTableBody.innerHTML =
                renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            updateStudentPagination(
                currentStudentPage,
                lastStudentPage
            );

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            studentError.textContent =
                'Unable to load students. Please try again.';

            studentError.hidden = false;

            updateStudentPagination(
                currentStudentPage,
                lastStudentPage
            );

            console.error(error);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    nextButton.addEventListener('click', function () {

        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    previousButton.addEventListener('click', function () {

        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    studentSearch.addEventListener('input', function () {

        clearTimeout(studentSearchTimeout);

        if (studentController) {
            studentController.abort();
        }

        previousButton.disabled = true;
        nextButton.disabled = true;

        studentSearchTimeout = setTimeout(function () {
            loadStudents(1);
        }, 300);
    });

</script>

@endsection

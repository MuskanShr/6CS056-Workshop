@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <h1 class="text-2xl font-bold text-gray-800">Courses</h1>

    <a href="{{ route('courses.create') }}"
       class="inline-block rounded-lg bg-blue-600 px-5 py-2.5 text-center font-medium text-white hover:bg-blue-700">
        + Add Course
    </a>
</div>

<div class="mb-5">
    <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">
        Search Courses
    </label>

    <input
        type="search"
        id="course-search"
        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
        placeholder="Search by course name..."
    >
</div>

<div id="course-error"
     class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700"
     hidden>
</div>

<div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
    <table class="w-full min-w-[750px] divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-100 text-left text-gray-700">
            <tr>
                <th class="px-4 py-3 font-semibold">#</th>
                <th class="px-4 py-3 font-semibold">Name</th>
                <th class="px-4 py-3 font-semibold">Duration</th>
                <th class="px-4 py-3 font-semibold">Fee</th>
                <th class="px-4 py-3 font-semibold">Difficulty</th>
                <th class="px-4 py-3 font-semibold">Status</th>
                <th class="px-4 py-3 text-right font-semibold">Actions</th>
            </tr>
        </thead>

        <tbody id="course-results" class="divide-y divide-gray-200">
            @forelse ($courses as $course)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $course->id }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $course->name }}</td>
                    <td class="px-4 py-3">{{ $course->duration }} wks</td>
                    <td class="px-4 py-3">Rs. {{ number_format($course->fee, 2) }}</td>
                    <td class="px-4 py-3">{{ $course->difficulty }}</td>

                    <td class="px-4 py-3">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <td class="px-4 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('courses.show', $course) }}"
                               class="rounded-md bg-blue-100 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-200">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="rounded-md bg-yellow-100 px-3 py-1.5 text-xs font-medium text-yellow-700 hover:bg-yellow-200">
                                Edit
                            </a>

                            <form action="{{ route('courses.destroy', $course) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Delete this course?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="rounded-md bg-red-100 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-200">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                        No courses found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    const courseError = document.querySelector('#course-error');

    const csrfToken = @json(csrf_token());
    const searchUrl = @json(route('courses.search'));
    const coursesUrl = @json(url('/courses'));

    let searchTimeout;
    let courseController = null;

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = String(value ?? '');
        return element.innerHTML;
    }

    function buildTableRow(course) {
        const id = encodeURIComponent(course.id);
        const active = course.is_active;

        return `
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">${escapeHtml(course.id)}</td>
                <td class="px-4 py-3 font-medium text-gray-800">${escapeHtml(course.name)}</td>
                <td class="px-4 py-3">${escapeHtml(course.duration)} wks</td>
                <td class="px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>

                <td class="px-4 py-3">
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold ${active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'}">
                        ${active ? 'Active' : 'Inactive'}
                    </span>
                </td>

                <td class="px-4 py-3 text-right">
                    <div class="flex justify-end gap-2">
                        <a href="${coursesUrl}/${id}"
                           class="rounded-md bg-blue-100 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-200">
                            View
                        </a>

                        <a href="${coursesUrl}/${id}/edit"
                           class="rounded-md bg-yellow-100 px-3 py-1.5 text-xs font-medium text-yellow-700 hover:bg-yellow-200">
                            Edit
                        </a>

                        <form action="${coursesUrl}/${id}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Delete this course?');">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit"
                                    class="rounded-md bg-red-100 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-200">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        `;
    }

    async function searchCourses(search) {

        if (courseController) {
            courseController.abort();
        }

        const controller = new AbortController();
        courseController = controller;

        courseError.hidden = true;

        const params = new URLSearchParams({
            search: search
        });

        try {
            const response = await fetch(
                `${searchUrl}?${params.toString()}`,
                {
                    signal: controller.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error(`HTTP error: ${response.status}`);
            }

            const courses = await response.json();

            if (controller.signal.aborted) {
                return;
            }

            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                `;

                return;
            }

            courseResults.innerHTML =
                courses.map(buildTableRow).join('');

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            courseError.textContent =
                'Unable to load courses. Please try again.';

            courseError.hidden = false;

            console.error(error);
        }
    }

    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimeout);

        if (courseController) {
            courseController.abort();
        }

        const search = this.value.trim();

        searchTimeout = setTimeout(function () {
            searchCourses(search);
        }, 300);
    });
</script>

@endsection

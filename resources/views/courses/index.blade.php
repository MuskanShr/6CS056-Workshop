@extends('layouts.app')
@section('title', 'Courses')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        + Add Course
    </a>
</div>

<div class="mb-3">
    <label for="course-search" class="form-label">
        Search Courses
    </label>

    <input
        type="search"
        id="course-search"
        class="form-control"
        placeholder="Search by course name..."
    >
</div>

<div id="course-error" class="alert alert-danger" hidden></div>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} wks</td>
                    <td>Rs. {{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>
                        <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <td class="text-end">
                        <a href="{{ route('courses.show', $course) }}"
                           class="btn btn-sm btn-info">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('courses.destroy', $course) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Delete this course?');">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">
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
            <tr>
                <td>${escapeHtml(course.id)}</td>
                <td>${escapeHtml(course.name)}</td>
                <td>${escapeHtml(course.duration)} wks</td>
                <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                <td>${escapeHtml(course.difficulty)}</td>

                <td>
                    <span class="badge ${active ? 'bg-success' : 'bg-secondary'}">
                        ${active ? 'Active' : 'Inactive'}
                    </span>
                </td>

                <td class="text-end">

                    <a href="${coursesUrl}/${id}"
                       class="btn btn-sm btn-info">
                        View
                    </a>

                    <a href="${coursesUrl}/${id}/edit"
                       class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form action="${coursesUrl}/${id}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Delete this course?');">

                        <input type="hidden"
                               name="_token"
                               value="${csrfToken}">

                        <input type="hidden"
                               name="_method"
                               value="DELETE">

                        <button class="btn btn-sm btn-danger">
                            Delete
                        </button>

                    </form>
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
                        <td colspan="7" class="text-center text-muted">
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

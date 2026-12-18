@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-2xl font-bold text-gray-800">Courses</h1>

    <a href="{{ route('courses.create') }}"
       class="rounded-lg bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700">
        Create Course
    </a>
</div>

<div class="mb-6">
    <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">
        Search Courses
    </label>

    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
    >
</div>

<div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
            <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Duration</th>
                <th class="px-4 py-3">Fee</th>
                <th class="px-4 py-3">Difficulty</th>
                <th class="px-4 py-3">Active</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>

        <tbody id="course-results" class="divide-y divide-gray-200 text-gray-700">
            @forelse($courses as $course)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $course->id }}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                    <td class="px-4 py-3">{{ $course->duration }} weeks</td>
                    <td class="px-4 py-3">Rs. {{ number_format($course->fee, 2) }}</td>
                    <td class="px-4 py-3">{{ $course->difficulty }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium
                            {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $course->is_active ? 'Yes' : 'No' }}
                        </span>
                    </td>

                    <td class="px-4 py-3">
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('courses.show', $course) }}"
                               class="font-medium text-blue-600 hover:text-blue-800">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="font-medium text-yellow-600 hover:text-yellow-800">
                                Edit
                            </a>

                            <x-delete-form :action="route('courses.destroy', $course)" />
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

@endsection

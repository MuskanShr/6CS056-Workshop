@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="mx-auto max-w-3xl">
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <h1 class="text-2xl font-bold text-gray-800">Course Details</h1>

            <span class="w-fit rounded-full px-3 py-1 text-sm font-semibold {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <div class="divide-y divide-gray-200">

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <span class="font-medium text-gray-500">ID</span>
                <span class="text-gray-800 sm:col-span-2">{{ $course->id }}</span>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <span class="font-medium text-gray-500">Name</span>
                <span class="text-gray-800 sm:col-span-2">{{ $course->name }}</span>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <span class="font-medium text-gray-500">Description</span>
                <span class="whitespace-pre-line text-gray-800 sm:col-span-2">{{ $course->description }}</span>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <span class="font-medium text-gray-500">Duration</span>
                <span class="text-gray-800 sm:col-span-2">{{ $course->duration }} weeks</span>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <span class="font-medium text-gray-500">Fee</span>
                <span class="text-gray-800 sm:col-span-2">Rs. {{ number_format($course->fee, 2) }}</span>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <span class="font-medium text-gray-500">Difficulty</span>
                <span class="text-gray-800 sm:col-span-2">{{ $course->difficulty }}</span>
            </div>

        </div>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-lg bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-lg bg-gray-200 px-5 py-2.5 font-medium text-gray-700 hover:bg-gray-300">
                Back to Courses
            </a>
        </div>

    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', $course->name)

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-bold text-gray-800">
                {{ $course->name }}
            </h1>

            <span class="rounded-full px-3 py-1 text-sm font-medium
                {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <dl class="divide-y divide-gray-200">
            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <dt class="font-semibold text-gray-600">Description</dt>
                <dd class="text-gray-800 sm:col-span-2">{{ $course->description }}</dd>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <dt class="font-semibold text-gray-600">Duration</dt>
                <dd class="text-gray-800 sm:col-span-2">{{ $course->duration }} weeks</dd>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <dt class="font-semibold text-gray-600">Fee</dt>
                <dd class="text-gray-800 sm:col-span-2">Rs. {{ number_format($course->fee, 2) }}</dd>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <dt class="font-semibold text-gray-600">Difficulty</dt>
                <dd class="text-gray-800 sm:col-span-2">{{ $course->difficulty }}</dd>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <dt class="font-semibold text-gray-600">Created</dt>
                <dd class="text-gray-800 sm:col-span-2">{{ $course->created_at }}</dd>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <dt class="font-semibold text-gray-600">Updated</dt>
                <dd class="text-gray-800 sm:col-span-2">{{ $course->updated_at }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-lg bg-yellow-500 px-5 py-2.5 font-medium text-white hover:bg-yellow-600">
                Edit
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-lg bg-gray-200 px-5 py-2.5 font-medium text-gray-700 hover:bg-gray-300">
                Back
            </a>
        </div>
    </div>
</div>
@endsection

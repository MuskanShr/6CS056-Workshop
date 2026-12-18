@extends('layouts.app')

@section('title', $student->name)

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-6 text-2xl font-bold text-gray-800">
            {{ $student->name }}
        </h1>

        <dl class="divide-y divide-gray-200">

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <dt class="font-semibold text-gray-600">Email</dt>
                <dd class="text-gray-800 sm:col-span-2">{{ $student->email }}</dd>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <dt class="font-semibold text-gray-600">Phone</dt>
                <dd class="text-gray-800 sm:col-span-2">{{ $student->phone }}</dd>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <dt class="font-semibold text-gray-600">Address</dt>
                <dd class="text-gray-800 sm:col-span-2">{{ $student->address ?? 'N/A' }}</dd>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <dt class="font-semibold text-gray-600">Date of birth</dt>
                <dd class="text-gray-800 sm:col-span-2">
                    {{ $student->date_of_birth?->format('d M Y') ?? 'N/A' }}
                </dd>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <dt class="font-semibold text-gray-600">Created</dt>
                <dd class="text-gray-800 sm:col-span-2">{{ $student->created_at }}</dd>
            </div>

            <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3">
                <dt class="font-semibold text-gray-600">Updated</dt>
                <dd class="text-gray-800 sm:col-span-2">{{ $student->updated_at }}</dd>
            </div>

        </dl>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('students.edit', $student) }}"
               class="rounded-lg bg-yellow-500 px-5 py-2.5 font-medium text-white hover:bg-yellow-600">
                Edit
            </a>

            <a href="{{ route('students.index') }}"
               class="rounded-lg bg-gray-200 px-5 py-2.5 font-medium text-gray-700 hover:bg-gray-300">
                Back
            </a>
        </div>

    </div>
</div>
@endsection

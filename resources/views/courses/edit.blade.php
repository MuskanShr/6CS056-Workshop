@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-800">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')

            @include('courses._form')

            <div class="mt-6 flex flex-wrap gap-3">
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700">
                    Update Course
                </button>

                <a href="{{ route('courses.index') }}"
                   class="rounded-lg bg-gray-200 px-5 py-2.5 font-medium text-gray-700 hover:bg-gray-300">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

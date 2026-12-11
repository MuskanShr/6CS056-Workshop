
@extends('layouts.app')

@section('title', 'Create Student')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">Create Student</h1>

                <form action="{{ route('students.store') }}" method="POST">
                    @csrf

                    @include('students._form')

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            Create Student
                        </button>

                        <a href="{{ route('students.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

@endsection

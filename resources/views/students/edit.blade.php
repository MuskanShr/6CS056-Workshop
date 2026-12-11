
@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">Edit Student</h1>

                <form action="{{ route('students.update', $student) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    @include('students._form')

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            Update Student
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

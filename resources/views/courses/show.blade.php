@extends('layouts.app')

@section('title', $course->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0">{{ $course->name }}</h1>

                    <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <dl class="row">
                    <dt class="col-sm-3">Description</dt>
                    <dd class="col-sm-9">{{ $course->description }}</dd>

                    <dt class="col-sm-3">Duration</dt>
                    <dd class="col-sm-9">{{ $course->duration }} weeks</dd>

                    <dt class="col-sm-3">Fee</dt>
                    <dd class="col-sm-9">Rs. {{ number_format($course->fee, 2) }}</dd>

                    <dt class="col-sm-3">Difficulty</dt>
                    <dd class="col-sm-9">{{ $course->difficulty }}</dd>

                    <dt class="col-sm-3">Created</dt>
                    <dd class="col-sm-9">{{ $course->created_at }}</dd>

                    <dt class="col-sm-3">Updated</dt>
                    <dd class="col-sm-9">{{ $course->updated_at }}</dd>
                </dl>

                <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">
                    Edit
                </a>

                <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                    Back
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
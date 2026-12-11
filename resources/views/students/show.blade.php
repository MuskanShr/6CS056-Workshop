@extends('layouts.app')

@section('title', $student->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">{{ $student->name }}</h1>

                <dl class="row">
                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9">{{ $student->email }}</dd>

                    <dt class="col-sm-3">Phone</dt>
                    <dd class="col-sm-9">{{ $student->phone }}</dd>

                    <dt class="col-sm-3">Address</dt>
                    <dd class="col-sm-9">{{ $student->address ?? 'N/A' }}</dd>

                    <dt class="col-sm-3">Date of birth</dt>
                    <dd class="col-sm-9">
                        {{ $student->date_of_birth?->format('d M Y') ?? 'N/A' }}
                    </dd>

                    <dt class="col-sm-3">Created</dt>
                    <dd class="col-sm-9">{{ $student->created_at }}</dd>

                    <dt class="col-sm-3">Updated</dt>
                    <dd class="col-sm-9">{{ $student->updated_at }}</dd>
                </dl>

                <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">
                    Edit
                </a>

                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    Back
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
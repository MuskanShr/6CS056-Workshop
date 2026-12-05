@extends('layouts.app')

@section('content')
<h1>Create Student</h1>

<form action="{{ route('students.store') }}" method="POST">
    @csrf
    @include('students._form')
    <button type="submit">Create Student</button>
</form>
@endsection
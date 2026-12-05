
@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
<div class="container">
    <h1>Create Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}">
            @error('name') <p>{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}">
            @error('email') <p>{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone">Phone</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone') }}">
            @error('phone') <p>{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="address">Address</label>
            <textarea name="address" id="address">{{ old('address') }}</textarea>
            @error('address') <p>{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="date_of_birth">Date of Birth</label>
            <input type="date" name="date_of_birth" id="date_of_birth"
                   value="{{ old('date_of_birth') }}">
            @error('date_of_birth') <p>{{ $message }}</p> @enderror
        </div>

        <button type="submit">Create Student</button>
    </form>
</div>
@endsection

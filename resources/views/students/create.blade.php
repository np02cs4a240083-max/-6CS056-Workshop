
@extends('layouts.app')

@section('title', 'Register Student')

@section('content')

<div class="page-header">
    <div>
        <h1>Register New Student</h1>
        <p class="subtitle">Enter the student's information below.</p>
    </div>
</div>

<div class="card">

    <form action="{{ route('students.store') }}" method="POST">

        @csrf

        <div class="form-group">
            <label>Full Name</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name') }}"
                   placeholder="Enter student name">

            @error('name')
                <p class="alert-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Email Address</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   placeholder="Enter email address">

            @error('email')
                <p class="alert-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Phone Number</label>

            <input type="text"
                   name="phone"
                   class="form-control"
                   value="{{ old('phone') }}"
                   placeholder="Enter phone number">

            @error('phone')
                <p class="alert-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Address</label>

            <input type="text"
                   name="address"
                   class="form-control"
                   value="{{ old('address') }}"
                   placeholder="Enter address">

            @error('address')
                <p class="alert-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Date of Birth</label>

            <input type="date"
                   name="date_of_birth"
                   class="form-control"
                   value="{{ old('date_of_birth') }}">

            @error('date_of_birth')
                <p class="alert-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Register Student
        </button>

        <a href="{{ route('students.index') }}" class="btn btn-edit">
            Cancel
        </a>

    </form>

</div>

@endsection

@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="page-header">
    <div>
        <h1>Edit Student</h1>
        <p class="subtitle">Update student information.</p>
    </div>
</div>

<div class="card">

    <form action="{{ route('students.update', $student->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Full Name</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $student->name) }}">

            @error('name')
                <p class="alert-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Email Address</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $student->email) }}">

            @error('email')
                <p class="alert-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Phone Number</label>

            <input type="text"
                   name="phone"
                   class="form-control"
                   value="{{ old('phone', $student->phone) }}">

            @error('phone')
                <p class="alert-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Address</label>

            <input type="text"
                   name="address"
                   class="form-control"
                   value="{{ old('address', $student->address) }}">

            @error('address')
                <p class="alert-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Date of Birth</label>

            <input type="date"
                   name="date_of_birth"
                   class="form-control"
                   value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}">

            @error('date_of_birth')
                <p class="alert-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Update Student
        </button>

        <a href="{{ route('students.index') }}" class="btn btn-edit">
            Cancel
        </a>

    </form>

</div>

@endsection
@extends('layouts.app')

@section('content')

<div class="card shadow p-4">
    <h3 class="mb-3">Edit Student</h3>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Student ID</label>
        <input type="text" name="student_id" value="{{ $student->student_id }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Full Name</label>
        <input type="text" name="full_name" value="{{ $student->full_name }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Course</label>
        <input type="text" name="course" value="{{ $student->course }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Year Level</label>
        <input type="text" name="year_level" value="{{ $student->year_level }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ $student->email }}" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>

    </form>
</div>

@endsection
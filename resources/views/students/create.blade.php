@extends('layouts.app')

@section('content')

<div class="card shadow p-4">
    <h3 class="mb-3">Add Student</h3>

    <form action="{{ route('students.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Student ID</label>
        <input type="text" name="student_id" class="form-control">
    </div>

    <div class="mb-3">
        <label>Full Name</label>
        <input type="text" name="full_name" class="form-control">
    </div>

    <div class="mb-3">
        <label>Course</label>
        <input type="text" name="course" class="form-control">
    </div>

    <div class="mb-3">
        <label>Year Level</label>
        <input type="text" name="year_level" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>

    </form>
</div>

@endsection
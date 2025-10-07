@extends('layouts.app')

@section('content')
<div class="form-container">
    <h2>Add Student</h2>
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="course" placeholder="Course" required>
        <input type="text" name="year" placeholder="Year Level" required>
        <button type="submit" class="btn-primary">Add Student</button>
    </form>
</div>
@endsection

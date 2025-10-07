@extends('layouts.app')

@section('content')
<div class="form-container">
    <h2>Edit Student</h2>
    <form action="{{ route('students.update', $student['id']) }}" method="POST">
        @csrf
        <input type="text" name="name" value="{{ $student['name'] }}" required>
        <input type="text" name="course" value="{{ $student['course'] }}" required>
        <input type="text" name="year" value="{{ $student['year'] }}" required>
        <button type="submit" class="btn-primary">Update</button>
    </form>
</div>
@endsection

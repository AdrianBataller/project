@extends('layouts.app')

@section('content')
<div class="dashboard">
    <h2>Student Management</h2>
    <a href="{{ route('students.add') }}" class="btn-primary">+ Add Student</a>

    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Course</th>
                <th>Year</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student['name'] }}</td>
                    <td>{{ $student['course'] }}</td>
                    <td>{{ $student['year'] }}</td>
                    <td>
                        <a href="{{ route('students.edit', $student['id']) }}" class="btn-edit">Edit</a>
                        <a href="{{ route('students.delete', $student['id']) }}" class="btn-delete">Delete</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No students yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

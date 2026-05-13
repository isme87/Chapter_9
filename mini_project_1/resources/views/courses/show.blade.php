@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
<div class="mb-4">
    <h1>{{ $course->title }}</h1>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
    <a href="{{ route('students.create') }}" class="btn btn-success">Add Student</a>
</div>

<h3>Students</h3>
@if ($course->students->isEmpty())
    <p>No students assigned to this course yet.</p>
@else
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($course->students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>
                        <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-primary">View</a>
                        <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection

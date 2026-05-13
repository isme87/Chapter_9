@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="mb-4">
    <h1>{{ $student->name }}</h1>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Course:</strong> {{ $student->course->title ?? 'Unassigned' }}</p>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit Student</a>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Student Details</h1>
    
    <div>
        <p><strong>ID:</strong> {{ $student->id }}</p>
        <p><strong>Name:</strong> {{ $student->name }}</p>
        <p><strong>Email:</strong> {{ $student->email }}</p>
        <p><strong>Phone:</strong> {{ $student->phone }}</p>
    </div>

    <div style="margin-top: 1rem;">
        <a href="{{ route('student.index') }}" class="btn btn-secondary">Back to List</a>
        <a href="{{ route('student.edit', $student->id) }}" class="btn btn-primary">Edit this Student</a>
    </div>
</div>
@endsection
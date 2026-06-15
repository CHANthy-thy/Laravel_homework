@extends('layouts.app')

@section('content')
<div class="card">
    <h1>{{ isset($student) ? 'Edit Student' : 'New Student' }}</h1>
    
    <form method="POST" action="{{ isset($student) ? route('student.update', $student->id) : route('student.store') }}">
        @csrf
        @if(isset($student)) 
            @method('PUT') 
        @endif

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $student->name ?? '') }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $student->email ?? '') }}" required>

        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $student->phone ?? '') }}" required>

        <button type="submit">Save</button>
        <a href="{{ route('student.index') }}">Cancel</a>
    </form>
</div>
@endsection
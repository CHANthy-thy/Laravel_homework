@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Studdent</h1>
        <p>Quiz Laravel.</p>
        <div class="actions" style="margin-top:1rem;">
            <a href="{{ route('student.index') }}" class="btn btn-primary">Manage Student</a>
        </div>
    </div>
@endsection

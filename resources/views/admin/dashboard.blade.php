@extends('layouts.app')

@section('content')

    <div class="dashboard-container">
        <h2>Welcome to Admin Page!</h2>

        <div class="card"><a href="{{ url('/admin/students') }}">Manage Students</a></div>
        <div class="card"><a href="{{ url('/admin/tutors') }}">Manage Tutors</a></div>
        <div class="card"><a href="{{ url('/admin/sessions') }}">Manage Sessions</a></div>
        <div class="card"><a href="{{ url('/admin/enrollments') }}">Manage Payment Status</a></div>
    </div>

@endsection

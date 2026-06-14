@extends('layouts.app')

@section('content')

    <div class="dashboard-container">
        <h2>Welcome, {{ Auth::user()->name }}</h2>
        <p>This is your student dashboard.</p>

        <div class="card"><a href="{{ url('/student/profile') }}">Edit Profile</a></div>
        <div class="card"><a href="{{ url('/student/sessions') }}">Join Sessions</a></div>
        <div class="card"><a href="{{ url('/student/enrollments') }}">View My Sessions</a></div>
        <div class="card"><a href="{{ url('/student/join-class') }}">Enter Live Class</a></div>
@endsection
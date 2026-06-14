@extends('layouts.app')

@section('content')

    <div class="dashboard-container">
        <h2>Welcome to Tutor Page!</h2>

        <div class="card"><a href="{{ url('/tutor/profile') }}">Edit Profile</a></div>
        <div class="card"><a href="{{ url('/tutor/sessions') }}">My Sessions</a></div>
        <div class="card"><a href="{{ url('/tutor/sessions/students') }}">View My Students</a></div>
        <div class="card"><a href="{{ url('/tutor/join-class') }}">Enter Live Class</a></div>
    </div>

@endsection
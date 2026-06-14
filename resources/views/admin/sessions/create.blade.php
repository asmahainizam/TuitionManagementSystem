@extends('layouts.app')

@section('content')
    <h1>Add New Session</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ url('/admin/sessions') }}">
        @csrf

        <label>Session Name</label>
            <input type="text" name="session_name" required><br><br>

        <label>Subject</label>
            <select name="subject" required>
                <option value="Mathematics">Mathematics</option>
                <option value="Science">Science</option>
                <option value="English">English</option>
                <option value="Bahasa Melayu">Bahasa Melayu</option>
                <option value="History">History</option>
                <option value="Account">Account</option>
                <option value="Business">Business</option>
                <option value="Physics">Physics</option>
                <option value="Biology">Biology</option>
                <option value="Chemistry">Chemistry</option>
                <option value="Add Math">Add Math</option>
            </select>

        <label>Level</label>
            <select name="level" required>
                <option value="form1">Form 1</option>
                <option value="form2">Form 2</option>
                <option value="form3">Form 3</option>
                <option value="form4">Form 4</option>
                <option value="form5">Form 5</option>
            </select>

        <label>Tutor</label>
            <select name="tutor_id" required>
                <option value="">-- Select Tutor --</option>
                @foreach ($tutors as $tutor)
                    <option value="{{ $tutor->id }}">{{ $tutor->name }} ({{ $tutor->email }})</option>
                @endforeach
            </select><br><br>

        <label for="day">Day</label>
        <select name="day" required>
            <option value="Monday">Monday</option>
            <option value="Tuesday">Tuesday</option>
            <option value="Wednesday">Wednesday</option>
            <option value="Thursday">Thursday</option>
            <option value="Friday">Friday</option>
            <option value="Saturday">Saturday</option>
            <option value="Sunday">Sunday</option>
        </select><br><br>

        <label for="time">Start Time</label>
        <input type="time" name="time_start" required><br><br>

        <label>End Time</label>
        <input type="time" name="time_end" required><br><br>

        <label>Zoom/Meet Link</label>
        <input type="text" name="meeting_link" value="{{ $session->meeting_link ?? '' }}"><br><br>

        
        <button type="submit">Add Session</button>
    </form>

    
@endsection

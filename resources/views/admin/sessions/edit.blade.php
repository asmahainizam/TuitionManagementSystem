@extends('layouts.app')

@section('content')
<h1>Edit Session</h1>

<form action="{{ url('/admin/sessions/'.$session->id) }}" method="POST">
    @csrf

    <label>Session Name</label>
    <input type="text" name="session_name" value="{{ $session->session_name }}" required><br><br>

    <label>Subject</label>
    <select name="subject" required>
        <option value="Mathematics" {{ $session->subject == 'Mathematics' ? 'selected' : '' }}>Mathematics</option>
        <option value="Science" {{ $session->subject == 'Science' ? 'selected' : '' }}>Science</option>
        <option value="English" {{ $session->subject == 'English' ? 'selected' : '' }}>English</option>
        <option value="Bahasa Melayu" {{ $session->subject == 'Bahasa Melayu' ? 'selected' : '' }}>Bahasa Melayu</option>
        <option value="History" {{ $session->subject == 'History' ? 'selected' : '' }}>History</option>
        <option value="Account" {{ $session->subject == 'Account' ? 'selected' : '' }}>Account</option>
        <option value="Business" {{ $session->subject == 'Business' ? 'selected' : '' }}>Business</option>
        <option value="Physics" {{ $session->subject == 'Physics' ? 'selected' : '' }}>Physics</option>
        <option value="Biology" {{ $session->subject == 'Biology' ? 'selected' : '' }}>Biology</option>
        <option value="Chemistry" {{ $session->subject == 'Chemistry' ? 'selected' : '' }}>Chemistry</option>
        <option value="Add Math" {{ $session->subject == 'Add Math' ? 'selected' : '' }}>Add Math</option>
    </select>

    <label>Level</label>
    <select name="level" required>
        <option value="form1" {{ $session->level == 'form1' ? 'selected' : '' }}>Form 1</option>
        <option value="form2" {{ $session->level == 'form2' ? 'selected' : '' }}>Form 2</option>
        <option value="form3" {{ $session->level == 'form3' ? 'selected' : '' }}>Form 3</option>
        <option value="form4" {{ $session->level == 'form4' ? 'selected' : '' }}>Form 4</option>
        <option value="form5" {{ $session->level == 'form5' ? 'selected' : '' }}>Form 5</option>
    </select>

    <label>Tutor</label>
    <select name="tutor_id" required>
        @foreach($tutors as $tutor)
            <option value="{{ $tutor->id }}" {{ $session->tutor_id == $tutor->id ? 'selected' : '' }}>
                {{ $tutor->name }}
            </option>
        @endforeach
    </select><br><br>

    <label for="day">Day</label>
    <select name="day" required>
        <option value="Monday" {{ $session->day == 'Monday' ? 'selected' : '' }}>Monday</option>
        <option value="Tuesday" {{ $session->day == 'Tuesday' ? 'selected' : '' }}>Tuesday</option>
        <option value="Wednesday" {{ $session->day == 'Wednesday' ? 'selected' : '' }}>Wednesday</option>
        <option value="Thursday" {{ $session->day == 'Thursday' ? 'selected' : '' }}>Thursday</option>
        <option value="Friday" {{ $session->day == 'Friday' ? 'selected' : '' }}>Friday</option>
        <option value="Saturday" {{ $session->day == 'Saturday' ? 'selected' : '' }}>Saturday</option>
        <option value="Sunday" {{ $session->day == 'Sunday' ? 'selected' : '' }}>Sunday</option>
    </select>

    <label for="time">Time Start</label>
    <input type="time" name="time_start" value="{{ $session->time_start }}" required><br><br>

    <label>End Time</label>
    <input type="time" name="time_end" value="{{ $session->time_end }}" required><br><br>

    <label>Zoom/Meet Link</label>
    <input type="text" name="meeting_link" value="{{ $session->meeting_link }}"><br><br>

    <button type="submit">Update Session</button>
</form>
@endsection

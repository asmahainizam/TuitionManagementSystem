@extends('layouts.app')

@section('content')
    <h1>Edit Tutor Profile</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ url('/tutor/profile') }}">
        @csrf

        <label>Full Name</label>
        <input type="text" name="full_name" value="{{ $tutor->full_name }}" required><br><br>

        <label>Display Name </label>
        <input type="text" name="name" value="{{ $tutor->name }}" required><br><br>

        <label>Email</label>
        <input type="email" name="email" value="{{ $tutor->email }}" required><br><br>

        <label>IC Number</label>
        <input type="text" name="ic_number" value="{{ $tutor->ic_number }}" required><br><br>

        <label>Phone Number</label>
        <input type="text" name="phone" value="{{ $tutor->phone }}" required><br><br>

        <label>Subjects Taught</label><br>

        @php
            $allSubjects = ['Mathematics', 'Science', 'English', 'Bahasa Melayu', 'History', 'Account', 'Business', 'Physics', 'Biology', 'Chemistry', 'Add Math'];
        @endphp
        
        @foreach ($allSubjects as $subject)
            <div class="subjects">
                <label>
                    <input type="checkbox" name="subjects[]" value="{{ $subject }}"
                        {{ in_array($subject, $selectedSubjects ?? []) ? 'checked' : '' }}>
                    {{ $subject }}<br>
                </label>
            </div>
        @endforeach <br>

        <label>New Password</label>
        <input type="password" name="password"><br><br>

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation"><br><br>

        <button type="submit">Update Profile</button>
    </form>
@endsection

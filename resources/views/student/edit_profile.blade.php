@extends('layouts.app')

@section('content')
    <h1>Edit Your Profile</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ url('/student/profile') }}">
        @csrf

        <label>Full Name:</label>
        <input type="text" name="name" value="{{ $student->name }}" required><br><br>

        <label>IC Number:</label>
        <input type="text" name="ic_number" value="{{ $student->ic_number }}" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $student->email }}" required><br><br>

        <label>Phone Number:</label>
        <input type="text" name="phone" value="{{ $student->phone }}" required><br><br>

        <label>Level:</label>
        <select name="level" required>
            <option value="form1" {{ $student->level == 'form1' ? 'selected' : '' }}>Form 1</option>
            <option value="form2" {{ $student->level == 'form2' ? 'selected' : '' }}>Form 2</option>
            <option value="form3" {{ $student->level == 'form3' ? 'selected' : '' }}>Form 3</option>
            <option value="form4" {{ $student->level == 'form4' ? 'selected' : '' }}>Form 4</option>
            <option value="form5" {{ $student->level == 'form5' ? 'selected' : '' }}>Form 5</option>
        </select><br><br>

        <div class="gender">
            <input type="radio" id="male" name="gender" value="male" {{ $student->gender == 'male' ? 'checked' : '' }}>
            <label for="male">Male</label>
        
            <input type="radio" id="female" name="gender" value="female" {{ $student->gender == 'female' ? 'checked' : '' }}>
            <label for="female">Female</label>
        </div><br>

        <label>New Password:</label>
        <input type="password" name="password"><br><br>

        <label>Confirm Password:</label>
        <input type="password" name="password_confirmation"><br><br>

        <button type="submit">Update Profile</button>
    </form>
@endsection

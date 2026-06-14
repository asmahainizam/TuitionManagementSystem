@extends('layouts.app')

@section('content')
    <h1>Add Tutor</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ url('/admin/tutors') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Name</label><br>
        <input type="text" name="name"  required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Upload Photo</label>
        <input type="file" name="photo" accept="image/*" required><br><br>

        <button type="submit">Add Tutor</button>
    </form>
@endsection

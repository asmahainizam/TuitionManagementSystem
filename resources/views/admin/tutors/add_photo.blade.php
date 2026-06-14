@extends('layouts.app')

@section('content')
    <h1>Upload Photo for {{ $tutor->name }}</h1>

    <form method="POST" action="{{ url('/admin/tutors/'.$tutor->id.'/photo') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="photo" accept="image/*" required>
        <button type="submit">Upload</button>
    </form>
@endsection

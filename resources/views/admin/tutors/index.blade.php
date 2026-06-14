@extends('layouts.app')

@section('content')
    <h1>List of Tutors</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($tutors->isEmpty())
        <p>No tutors found.</p>
    @else
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th></th>
                    <th>Full Name</th>
                    <th>Display Name</th>
                    <th>IC Number</th>
                    <th>Phone Number</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tutors as $tutor)
                    <tr>
                        <td>
                            @if($tutor->photo)
                                <img src="{{ asset('images/tutors/' . $tutor->photo) }}" class="tutor-img">
                            @else
                                No photo
                            @endif
                        </td>
                        <td>{{ $tutor->full_name }}</td>
                        <td>{{ $tutor->name }}</td>
                        <td>{{ $tutor->ic_number }}</td>
                        <td>{{ $tutor->phone}}</td>
                        <td>{{ $tutor->email }}</td>
                        <td>
                            <div class="action">
                                <form action="{{ url('/admin/tutors/'.$tutor->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this tutor?');">
                                    @csrf
                                    @method('DELETE')
                                <button type="submit">Delete</button>
                                </form>

                                <form>
                                    <a href="{{ url('/admin/tutors/'.$tutor->id.'/photo') }}">
                                        <button type="button">Add Photo</button>
                                    </a>
                                </form>
                            </div>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <br>
    <a href="{{ url('/admin/tutors/create') }}">
        <button>Add New Tutor</button>
    </a>
@endsection
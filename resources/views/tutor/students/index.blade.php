@extends('layouts.app')

@section('content')
    <h1>My Students</h1>

    @if ($sessions->isEmpty())
        <p>You have no assigned sessions.</p>
    @else
        @foreach ($sessions as $session)
            <h3>{{ $session->session_name }} ({{ $session->subject }})</h3>
            <p><strong>Day:</strong> {{ $session->day }} | <strong>Time:</strong> {{ $session->time_start }} - {{ $session->time_end }}</p>

            @if ($session->enrollments->isEmpty())
                <p>No students have joined this session yet.</p>
            @else
                <table border="1" cellpadding="10" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>IC Number</th>
                            <th>Phone</th>
                            <th>Payment Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($session->enrollments as $enrollment)
                            <tr>
                                <td>{{ $enrollment->user->name }}</td>
                                <td>{{ $enrollment->user->email }}</td>
                                <td>{{ $enrollment->user->ic_number }}</td>
                                <td>{{ $enrollment->user->phone }}</td>
                                <td>{{ ucfirst($enrollment->payment_status) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <br><hr><br>
        @endforeach
    @endif
@endsection

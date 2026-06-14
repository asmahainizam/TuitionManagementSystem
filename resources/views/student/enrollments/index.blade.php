@extends('layouts.app')

@section('content')
    <h1>My Joined Sessions</h1>

    @if ($enrollments->isEmpty())
        <p>You haven't joined any sessions yet.</p>
    @else
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th></th>
                    <th>Tutor</th>
                    <th>Session</th>
                    <th>Subject</th>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Payment Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($enrollments as $enrollment)
                    <tr>
                        <td>
                            @if($enrollment->session->tutor && $enrollment->session->tutor->photo)
                                <img src="{{ asset('images/tutors/' . $enrollment->session->tutor->photo) }}" class="tutor-img">
                            @else
                                No photo
                            @endif
                        </td>
                        <td>{{ $enrollment->session->tutor->name ?? 'N/A' }}</td>
                        <td>{{ $enrollment->session->session_name ?? 'N/A' }}</td>
                        <td>{{ $enrollment->session->subject ?? 'N/A' }}</td>
                        <td>{{ $enrollment->session->day ?? 'N/A' }}</td>
                        <td>{{ $enrollment->session->time_start ?? '-' }} - {{ $enrollment->session->time_end ?? '-' }}</td>
                        <td>{{ ucfirst($enrollment->payment_status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection

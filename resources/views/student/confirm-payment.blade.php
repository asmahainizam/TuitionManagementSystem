@extends('layouts.app')

@section('content')
    <h1>Confirm Your Payment</h1>

    @if ($sessions->isEmpty())
        <p>You haven't selected any sessions yet.</p>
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
                </tr>
            </thead>
            <tbody>
                @foreach ($sessions as $enrollment)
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
                    </tr>
                @endforeach
            </tbody>
        </table>

        <br>

    @php
        $adminPhone = '601151169051';
        $message = urlencode("Hi, I would like to proceed with the payment for the tuition sessions I have selected.");
        $waLink = "https://wa.me/{$adminPhone}?text={$message}";
    @endphp

    <a href="{{ $waLink }}" target="_blank">
        <button>Pay Now</button>
    </a>

    @endif

@endsection

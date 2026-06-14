@extends('layouts.app')

@section('content')
    <h1>My Sessions</h1>

    @if ($sessions->isEmpty())
        <p>You are not assigned to any sessions.</p>
    @else
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Session Name</th>
                    <th>Subject</th>
                    <th>Day</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sessions as $session)
                    <tr>
                        
                        <td>{{ $session->session_name }}</td>
                        <td>{{ $session->subject }}</td>
                        <td>{{ $session->day }}</td>
                        <td>{{ $session->time_start }} - {{ $session->time_end }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection

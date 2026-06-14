@extends('layouts.app')

@section('content')
    <h2>Your Live Classes</h2>

    @if ($sessions->isEmpty())
        <p>You have no classes with Zoom link.</p>
    @else
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>Session</th>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sessions as $session)
                    <tr>
                        <td>{{ $session->session_name }}</td>
                        <td>{{ $session->day }}</td>
                        <td>{{ $session->time_start }} - {{ $session->time_end }}</td>
                        <td>
                            @if ($session->meeting_link)
                            <a href="{{ $session->meeting_link }}" target="_blank">
                                <button>Enter Class</button>  
                            </a>
                            @else
                                <em>No link provided</em>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection

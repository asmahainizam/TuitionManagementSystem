@extends('layouts.app')

@section('content')
    <h1>Available Sessions</h1>

    {{-- Flash messages --}}
    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    {{-- Filter form --}}
    <form method="GET" action="{{ url('/student/sessions/filter') }}">
        <label for="subject">Filter by Subject:</label>
        <select name="subject" onchange="this.form.submit()">
            <option value="">-- All Subjects --</option>
            <option value="Mathematics" {{ request('subject') == 'Mathematics' ? 'selected' : '' }}>Mathematics</option>
            <option value="Science" {{ request('subject') == 'Science' ? 'selected' : '' }}>Science</option>
            <option value="English" {{ request('subject') == 'English' ? 'selected' : '' }}>English</option>
            <option value="Bahasa Melayu" {{ request('subject') == 'Bahasa Melayu' ? 'selected' : '' }}>Bahasa Melayu</option>
            <option value="History" {{ request('subject') == 'History' ? 'selected' : '' }}>History</option>
            <option value="Account" {{ request('subject') == 'Account' ? 'selected' : '' }}>Account</option>
            <option value="Business" {{ request('subject') == 'Business' ? 'selected' : '' }}>Business</option>
            <option value="Physics" {{ request('subject') == 'Physics' ? 'selected' : '' }}>Physics</option>
            <option value="Biology" {{ request('subject') == 'Biology' ? 'selected' : '' }}>Biology</option>
            <option value="Chemistry" {{ request('subject') == 'Chemistry' ? 'selected' : '' }}>Chemistry</option>
            <option value="Add Math" {{ request('subject') == 'Add Math' ? 'selected' : '' }}>Add Math</option>
        </select>
    </form>
    <br>


    @if($sessions->isEmpty())
        <p>No sessions found.</p>
    @else

        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th></th>
                    <th>Tutor</th>
                    <th>Session Name</th>
                    <th>Subject</th>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sessions as $session)
                    <tr>
                        <td>
                            @if($session->tutor && $session->tutor->photo)
                                <img src="{{ asset('images/tutors/' . $session->tutor->photo) }}" class="tutor-img">
                            @else
                                No photo
                            @endif
                        </td>
                        <td>{{ $session->tutor->name ?? 'N/A' }}</td>
                        <td>{{ $session->session_name ?? 'N/A' }}</td>
                        <td>{{ $session->subject ?? 'N/A' }}</td>
                        <td>{{ $session->day ?? 'N/A' }}</td>
                        <td>{{ $session->time_start ?? '-' }} - {{ $session->time_end ?? '-' }}</td>
                        <td>
                            @if(in_array($session->id, $joinedSessionIds))
                                <div class="action">
                                    <form action="{{ url('/student/sessions/'.$session->id.'/unjoin') }}" method="POST">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Are you sure you want to unjoin this session?')">
                                            Unjoin
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="action">
                                    <form method="POST" action="{{ url('/student/sessions/'.$session->id.'/join') }}" onsubmit="return confirm('Are you sure you want to join this session?');">
                                        @csrf
                                        <button type="submit">Join</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ url('/student/confirm-payment') }}">
            <button>Confirm & Pay</button>
        </a>
    @endif
@endsection
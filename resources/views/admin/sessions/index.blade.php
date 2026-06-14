@extends('layouts.app')

@section('content')
    <h1>All Sessions</h1>

    {{-- Flash messages --}}
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @elseif(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    {{-- Filter form --}}
    <form method="GET" action="{{ url('/admin/sessions') }}">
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
                    <th>Subjects</th>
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
                        <td>{{ $session->session_name }}</td>
                        <td>{{ $session->subject }}</td>
                        <td>{{ $session->day }}</td>
                        <td>{{ $session->time_start }} - {{ $session->time_end }}</td>
                        <td>

                            <div class="action">
                                <form action="{{ url('/admin/sessions/'.$session->id.'/edit') }}" method="GET">
                                    <button>Edit</button>
                                </form>
                            </div>

                            <div class="action">
                                <form action="{{ url('/admin/sessions/'.$session->id) }}" method="POST" onsubmit="return confirm('Delete this session?');">
                                    @csrf
                                    @method('DELETE')
                                <button type="submit">Delete</button>
                                </form>
                            </div>

                            @if ($session->meeting_link)
                            <div class="action">
                                <form>
                                    <button type="button" onclick="window.open('{{ $session->meeting_link }}', '_blank')">Join</button>
                                </form>
                            </div>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <br>
    <a href="{{ url('/admin/sessions/create') }}">
        <button>Add New Session</button>
    </a>
    
@endsection

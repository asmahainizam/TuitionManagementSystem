@extends('layouts.app')

@section('content')
    <h1>All Students</h1>

    @if($students->isEmpty())
        <p>No students found.</p>
    @else
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>IC Number</th>
                    <th>Phone</th>
                    <th>Level</th>
                    <th>Gender</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->ic_number }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>{{ ucfirst($student->level) }}</td>
                        <td>{{ ucfirst($student->gender) }}</td>
                        <td>
                            <div class="action">
                                <form action="{{ url('/admin/students/'.$student->id) }}" method="POST" onsubmit="return confirm('Are you sure to delete this student?');">
                                    @csrf
                                    @method('DELETE')
                                <button type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection

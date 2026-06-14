@extends('layouts.app')

@section('content')
    <h1>Manage Enrollment Payment Status</h1>

    @if (session('success'))
        <div>{{ session('success') }}</div>
    @endif

    <table border="1" cellpadding="10">
        <tr>
            <th>Student</th>
            <th>Session</th>
            <th>Payment Status</th>
        </tr>
        @foreach ($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>
                    @foreach ($student->enrollments as $e)
                        {{ $e->session->session_name }} ({{ ucfirst($e->payment_status) }})<br>
                    @endforeach
                </td>
                <td>
                    <div class="action">
                        <form method="POST" action="{{ url('/admin/enrollments/'.$student->id.'/update-payment') }}">
                            @csrf
                            @php
                                $allPaid = $student->enrollments->every(fn($e) => $e->payment_status === 'paid');
                            @endphp
                            <select name="payment_status">
                                <option value="pending" {{ !$allPaid ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $allPaid ? 'selected' : '' }}>Paid</option>
                            </select>
                            <button type="submit">Update</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
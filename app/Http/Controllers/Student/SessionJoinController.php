<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Session;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class SessionJoinController extends Controller
{
    /**
    * Get list of available sessions for student to join.
    *  
    * @group Student
    * @authenticated
    *
    * @response 200 {
    *   "sessions": [
    *     {
    *       "id": 19,
    *       "subject": "Mathematics",
    *       "tutor": "Miss Airysha"
    *     }
    *   ]
    * }
    */
    public function index()
    {
        $student = Auth::user();

        $sessions = Session::with('tutor')
            ->where('level', $student->level)
            ->get();

        $joinedSessionIds = $student->enrollments->pluck('session_id')->toArray();

        return view('student.sessions.index', compact('sessions', 'joinedSessionIds'));
    }

    /**
    * Join a session.
    *
    * @group Student
    * @authenticated
    *
    * @urlParam id integer required The ID of the session to join.
    *
    * @response 200 {
    *   "message": "Session joined successfully."
    * }
    */
    public function join($id)
    {
        $student = Auth::user();

        // Check limit
        if ($student->enrollments()->count() >= 3) {
            return redirect('/student/sessions')->with('error', 'You have reached your session limit.');
        }

        // Check already joined
        if ($student->enrollments()->where('session_id', $id)->exists()) {
            return redirect('/student/sessions')->with('error', 'You already joined this session.');
        }

        // Check if student has any unpaid sessions
        $hasPending = $student->enrollments()->where('payment_status', 'pending')->exists();
        if ($hasPending) {
            return redirect('/student/sessions')->with('error', 'Please complete payment for your current session(s) to enter the class.');
        }

        // Proceed to join
        Enrollment::create([
            'user_id' => $student->id,
            'session_id' => $id,
            'joined_at' => now(),
            'payment_status' => 'pending',
            'joined_at' => now(),
        ]);

        return redirect('/student/sessions')->with('success', 'Successfully joined the session.');
    }

    /**
    * Cancel a session enrollment.
    *
    * @group Student
    * @authenticated
    *
    * @urlParam id integer required The ID of the session to unjoin.
    *
    * @response 200 {
    *   "message": "Unjoined session successfully."
    * }
    */
    public function unjoin($id)
    {
        $student = Auth::user();
        $enrollment = Enrollment::where('user_id', $student->id)
            ->where('session_id', $id)
            ->first();

        if ($enrollment && $enrollment->payment_status === 'pending') {
            $enrollment->delete();
            return redirect('/student/sessions')->with('success', 'You have unjoined the session.');
        }

        return redirect('/student/sessions')->with('error', 'You can only unjoin unpaid sessions.');
    }


    /**
    * View payment confirmation page.
    *
    * @group Student
    * @authenticated
    *
    * @response view
    */
    public function confirmPayment()
    {
        $student = Auth::user();

        $sessions = $student->enrollments()
            ->where('payment_status', 'pending')
            ->with('session.tutor')
            ->get();

        return view('student.confirm-payment', compact('sessions'));
    }

    /**
    * Filter sessions by subject.
    *
    * @group Student
    * @authenticated
    *
    * @queryParam subject string The subject to filter by. Example: Math
    *
    * @response 200 {
    *   "sessions": [
    *     {
    *       "id": 7,
    *       "subject": "Physics",
    *       "tutor": "Sir Thariq"
    *     }
    *   ]
    * }
    */
    public function filterBySubject(Request $request)
    {
        $student = Auth::user();
        $selectedSubject = $request->subject;

        $query = Session::with('tutor')
            ->where('level', $student->level);

        if ($selectedSubject) {
            $query->where('subject', $selectedSubject);
        }

        $sessions = $query->get();
        $joinedSessionIds = $student->enrollments->pluck('session_id')->toArray();

        return view('student.sessions.filtered', compact('sessions', 'joinedSessionIds', 'selectedSubject'));
    }
}

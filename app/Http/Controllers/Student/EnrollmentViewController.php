<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Enrollment;

class EnrollmentViewController extends Controller
{
    /**
    * View all enrolled sessions.
    *
    * This endpoint returns a list of all sessions the authenticated student has enrolled in.
    *
    * @group Student
    * @authenticated
    *
    * @response 200 {
    *   "enrollments": [
    *     {
    *       "id": 1,
    *       "session": {
    *         "id": 1,
    *         "subject": "Mathematics",
    *         "tutor": "Sir Danish"
    *       },
    *       "payment_status": "pending"
    *     }
    *   ]
    * }
    */
    public function index()
    {
        $student = Auth::user();

        $enrollments = Enrollment::with('session.tutor')
            ->where('user_id', $student->id)
            ->get();

        return view('student.enrollments.index', compact('enrollments'));
    }
}

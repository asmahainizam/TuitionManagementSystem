<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Enrollment;
use App\Models\Session;

class JoinClassController extends Controller
{
    /**
    * View list of available classes to join.
    *
    * This endpoint shows the interface for students to browse and join available classes.
    *
    * @group Student
    * @authenticated
    *
    * @response 200 {
    *   "view": "student.join_class"
    * }
    */
    public function index()
    {
        $user = Auth::user();

        $sessions = Enrollment::with('session')
            ->where('user_id', $user->id)
            ->whereHas('session', function ($query) {
                $query->whereNotNull('meeting_link');
            })
            ->get()
            ->pluck('session');

        return view('student.join_class', compact('sessions'));
    }
}

<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Session;
use Illuminate\Support\Facades\Auth;

class StudentViewController extends Controller
{
    /**
    * View students in tutor's sessions.
    *
    * Display a list of all sessions conducted by the authenticated tutor,
    * along with the students enrolled in each session.
    *
    * @group Tutor
    * @authenticated
    *
    * @response 200 {
    *   "view": "tutor.students.index",
    *   "sessions": [
    *     {
    *       "id": 1,
    *       "subject": "Mathematics",
    *       "enrollments": [
    *         {
    *           "user": {
    *             "id": 10,
    *             "name": "Anis Faizah Binti Mohd Hainizam",
    *             "email": "afaaais05@gmail.com"
    *           }
    *         }
    *       ]
    *     }
    *   ]
    * }
    */
    public function index()
    {
        $tutor = Auth::user();
        
        $sessions = Session::with(['enrollments.user'])
                    ->where('tutor_id', $tutor->id)
                    ->get();

        return view('tutor.students.index', compact('sessions'));
    }
}

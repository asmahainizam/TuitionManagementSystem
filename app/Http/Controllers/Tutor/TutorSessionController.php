<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Session;

class TutorSessionController extends Controller
{
    /**
    * View sessions by the logged-in tutor.
    *
    * Retrieve a list of all teaching sessions created by the authenticated tutor.
    *
    * @group Tutor
    * @authenticated
    *
    * @response 200 {
    *   "view": "tutor.sessions.index",
    *   "sessions": [
    *     {
    *       "id": 3,
    *       "subject": "Account",
    *       "tutor_id": 6,
    *       "meeting_link": "https://meet.google.com/mxo-iijb-pwq",
    *       "day": Sunday
    *       "time_start": "08:00 PM"
    *       "time_end": "09.30 PM"
    *     }
    *   ]
    * }
    */
    public function index()
    {
        $tutor = Auth::user();
        $sessions = Session::where('tutor_id', $tutor->id)->get();

        return view('tutor.sessions.index', compact('sessions'));
    }
}
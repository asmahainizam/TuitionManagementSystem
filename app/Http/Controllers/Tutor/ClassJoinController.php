<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Session;

class ClassJoinController extends Controller
{
    /**
    * View joinable classes for tutor.
    *
    * Display a list of sessions that the authenticated tutor can join, 
    * where each session has a valid meeting link.
    *
    * @group Tutor
    * @authenticated
    *
    * @response 200 {
    *   "view": "tutor.join_class",
    *   "sessions": [
    *     {
    *       "id": 1,
    *       "subject": "Mathematics",
    *       "meeting_link": "https://meet.google.com/sft-aqpe-cwp"
    *     }
    *   ]
    * }
    */
    public function index()
    {
        $tutor = Auth::user();
        $sessions = Session::where('tutor_id', $tutor->id)
                            ->whereNotNull('meeting_link')
                            ->get();

        return view('tutor.join_class', compact('sessions'));
    }

}

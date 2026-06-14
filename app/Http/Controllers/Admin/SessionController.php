<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Session;
use App\Models\User;

class SessionController extends Controller
{
    /**
    * Show form to create a new session.
    *
    * @group Admin
    * Display the session creation form for admin.
    *
    * @response 200 view
    */
    public function create()
    {
        $tutors = User::where('role', 'tutor')->get();
        return view('admin.sessions.create', compact('tutors'));
    }

    /**
    * Store a newly created session.
    *
    * @group Admin
    * Save new session details submitted by admin.
    *
    * @bodyParam name string required The name of the session. Example: English Form 2 Session B
    * @bodyParam date string required Day. Example: Sunday
    * @bodyParam time_start string required Time start of the session. Example: 04:45 PM
    * @bodyParam time_end string required Time end of the session. Example: 05:45 PM
    * @bodyParam tutor_id integer required Tutor's ID. Example: 4
    *
    * @response 201 {
    *   "message": "Session created successfully"
    * }
    */
    public function store(Request $request)
    {
        $request->validate([
            'session_name' => 'required',
            'subject' => 'required',
            'tutor_id' => 'required|exists:users,id',
            'day' => 'required',
            'time_start' => 'required',
            'time_end' => 'required',
            'level' => 'required',
            'meeting_link' => 'nullable|url',
        ]);

        Session::create($request->all());

        return redirect('/admin/sessions/create')->with('success', 'Session added successfully!');
    }

    /**
    * List all sessions.
    *
    * @group Admin
    * Display a list of all sessions created in the system.
    *
    * @response 200 [
    *   {
    *     "id": 6,
    *     "name": "English Form 2 Session B",
    *     "day": "Sunday"
    *     "tutor": "Miss Airysha"
    *   }
    * ]
    */
    public function index(Request $request)
    {
        $query = Session::with('tutor');

        if ($request->has('subject') && !empty($request->subject)) {
            $query->where('subject', $request->subject);
        }

        $sessions = $query->get();

        return view('admin.sessions.index', compact('sessions'));
    }

    /**
    * Show edit form for a session.
    *
    * @group Admin
    * Display the form to edit an existing session.
    *
    * @urlParam id integer required The ID of the session to edit. Example: 1
    *
    * @response 200 view
    */
    public function edit($id)
    {
        $session = Session::findOrFail($id);
        $tutors = \App\Models\User::where('role', 'tutor')->get();
        return view('admin.sessions.edit', compact('session', 'tutors'));
    }

    /**
    * Update session details.
    *
    * @group Admin
    * Modify existing session information.
    *
    * @urlParam id integer required The ID of the session to update. Example: 1
    * @bodyParam name string required The new name of the session. Example: Science Form 1 Session A
    * @bodyParam date string required New day. Example: Monday
    * @bodyParam time_start string required New Time start of the session. Example: 04:45 PM
    * @bodyParam time_end string required New Time end of the session. Example: 05:45 PM
    *
    * @response 200 {
    *   "message": "Session updated successfully"
    * }
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            'session_name' => 'required',
            'subject' => 'required',
            'tutor_id' => 'required',
            'day' => 'required',
            'time_start' => 'required',
            'time_end' => 'required',
            'level' => 'required',
            'meeting_link' => 'nullable|url',
        ]);

        $session = Session::findOrFail($id);
        $session->update($request->all());

        return redirect('/admin/sessions')->with('success', 'Session updated successfully!');
    }

    /**
    * Delete a session.
    *
    * @group Admin
    * Remove a session permanently from the system.
    *
    * @urlParam id integer required The ID of the session to delete. Example: 1
    *
    * @response 200 {
    *   "message": "Session deleted successfully"
    * }
    */
    public function destroy($id)
    {
        $session = \App\Models\Session::findOrFail($id);
        $session->delete();

        return redirect('/admin/sessions')->with('success', 'Session deleted successfully!');
    }

}

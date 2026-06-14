<?php

namespace App\Http\Controllers\Admin;

use App\Models\Enrollment;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class EnrollmentController extends Controller
{
    /**
    * View all student enrollments.
    *
    * @group Admin
    * Show a list of all students with their enrolled sessions.
    *
    * @response 200 {
    *   "students": [
    *     {
    *       "id": 10,
    *       "name": "Anis Faizah Binti Mohd Hainizam",
    *       "enrollments": [
    *         {
    *           "session": {
    *             "id": 1, 2, 4,
    *             "name": "Mathematics Form 5 Session A", "Bahasa Melayu Form 5 Session B", "Biology Form 5 Session A"
    *           },
    *           "payment_status": "pending"
    *         }
    *       ]
    *     }
    *   ]
    * }
    */
    public function index()
    {
        $students = User::where('role', 'student')
            ->whereHas('enrollments')
            ->with(['enrollments.session'])
            ->get();

        return view('admin.enrollments.index', compact('students'));
    }

    /**
    * Update payment status for all sessions of a student.
    *
    * @group Admin
    * Set the payment status (e.g. paid/pending) for all sessions a student is enrolled in.
    *
    * @urlParam id integer required The ID of the student. Example: 10
    * @bodyParam payment_status string required The new payment status. Example: pending
    *
    * @response 200 {
    *   "message": "Payment status updated for all sessions."
    * }
    */
    public function updatePaymentStatus(Request $request, $id)
    {
        $student = User::findOrFail($id);
    
        foreach ($student->enrollments as $enrollment) {
            $enrollment->payment_status = $request->payment_status;
            $enrollment->save();
        }

        return redirect('/admin/enrollments')->with('success', 'Payment status updated for all sessions.');
    }
}

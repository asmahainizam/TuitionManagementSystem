<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class StudentController extends Controller
{
    /**
    * Get list of all students.
    *
    * @group Admin
    * Display a listing of all students in the system.
    *
    * @response 200 {
    *   "students": [
    *     {
    *       "id": 10,
    *       "name": "Anis Faizah Binti Mohd Hainizam",
    *       "email": "afaaais05@gmail.com",
    *       "role": "student"
    *     }
    *   ]
    * }
    */
    public function index()
    {
        $students = User::where('role', 'student')->get();
        return view('admin.students.index', compact('students'));
    }

    /**
    * Delete a student account.
    *
    * @group Admin
    * Remove a student from the system by their ID.
    *
    * @urlParam id integer required The ID of the student. Example: 3
    *
    * @response 200 {
    *   "message": "Student deleted successfully."
    * }
    */
    public function destroy($id)
    {
        $student = \App\Models\User::where('role', 'student')->findOrFail($id);
        $student->delete();

        return redirect('/admin/students')->with('success', 'Student deleted successfully!');
    }

}

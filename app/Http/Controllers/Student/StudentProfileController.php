<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StudentProfileController extends Controller
{
    /**
    * View student profile page.
    *
    * This endpoint displays the student's profile form.
    *
    * @group Student
    * @authenticated
    *
    * @response 200 {
    *   "view": "student.profile"
    * }
    */
    public function edit()
    {
        $student = Auth::user();
        return view('student.edit_profile', compact('student'));
    }


    /**
 * Update student profile.
 *
 * This endpoint allows students to update their profile information.
 *
 * @group Student
 * @authenticated
 *
 * @bodyParam name string required The student's full name.
 * @bodyParam email string required The student's email address.
 * @bodyParam ic_number string required The student's IC number.
 * @bodyParam phone string required The student's phone number.
 * @bodyParam password string The student's new password. Must be at least 6 characters. (optional)
 *
 * @response 200 {
 *   "message": "Profile updated successfully"
 * }
 */
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'ic_number' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'level' => 'required',
            'gender' => 'required',
            'password' => 'nullable|confirmed|min:6',
        ]);

        $student = Auth::user();
        $student->name = $request->name;
        $student->ic_number = $request->ic_number;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->level = $request->level;
        $student->gender = $request->gender;

        if ($request->filled('password')) {
            $student->password = Hash::make($request->password);
        }

        $student->save();

        return redirect('/student/profile')->with('success', 'Profile updated!');
    }
}

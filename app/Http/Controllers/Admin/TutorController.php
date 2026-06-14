<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class TutorController extends Controller
{
    public function create()
    {
        return view('admin.tutors.create');
    }


    /**
    *Add New Tutor to the system.
    *
    * @group Admin
    * 
    * @bodyParam name string required Tutor Name. Contoh: Miss Sara
    * @bodyParam email string required Email. Contoh: sara@email.com
    * @bodyParam photo file required Tutor Photo (jpg/png).
    *
    * @response 201 {
    *   "message": "Tutor added successfully!"
    * 
    * } 
    */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $filename = time().'_'.$request->photo->getClientOriginalName();
            $request->photo->move(public_path('images/tutors'), $filename);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('tutor123'),
            'role' => 'tutor',
            'photo' => $filename,
        ]);

        return redirect('/admin/tutors/create')->with('success', 'Tutor added successfully!');
    }


    /**
    * Get all tutors
    *
    * @group Admin
    * 
    * @response 200 scenario="List of tutors." {
    *   {
    *     "id": 4,
    *     "name": "Miss Airysha",
    *     "email": "aliarysh@email.com",
    *     "role": "tutor"
    *   }
    * }
    */

    public function index()
    {
        $tutors = \App\Models\User::where('role', 'tutor')->get();
        return view('admin.tutors.index', compact('tutors'));
    }

    /**
    * Delete tutor from system.
    *
    * @group Admin
    * 
    * @urlParam id integer required ID tutor. Example: 3
    * 
    * @response 200 {
    *   "message": "Tutor deleted successfully!"
    * }
    */

    public function destroy($id)
    {
        $tutor = \App\Models\User::where('role', 'tutor')->findOrFail($id);
        $tutor->delete();

        return redirect('/admin/tutors')->with('success', 'Tutor deleted successfully!');
    }

    public function editProfile()
    {
        $tutor = Auth::user();
        $selectedSubjects = $tutor->subjects ?? [];
        return view('tutor.edit_profile', compact('tutor','selectedSubjects'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'name' => 'required',
            'email' => 'required',
            'ic_number' => 'required',
            'phone' => 'required',
            'subjects' => 'required|array',
            'password' => 'nullable|confirmed|min:6'
        ]);

        $tutor = Auth::user();
        $tutor->full_name = $request->full_name;
        $tutor->name = $request->name;
        $tutor->email = $request->email;
        $tutor->ic_number = $request->ic_number;
        $tutor->phone = $request->phone;
        $tutor->subjects = $request->input('subjects', []);

        if ($request->filled('password')) {
            $tutor->password = Hash::make($request->password);
        }

        $tutor->save();

        return redirect('/tutor/profile')->with('success', 'Profile updated!');
    }

    public function addPhoto($id)
    {
        $tutor = User::where('role', 'tutor')->findOrFail($id);
        return view('admin.tutors.add_photo', compact('tutor'));
    }

    /**
    * Upload new photo for tutor.
    *
    * @group Admin
    *
    * @urlParam id integer required ID tutor. Example: 3
    * @bodyParam photo file required Photo format jpg/jpeg/png.
    *
    * @response 200 {
    *   "message": "Photo uploaded successfully."
    * }
    */

    public function storePhoto(Request $request, $id)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $tutor = User::where('role', 'tutor')->findOrFail($id);
        
        $file = $request->file('photo');
        $filename = time() . '_' . $file->getClientOriginalName();

        $file->move(public_path('images/tutors'), $filename);

        $tutor->photo = $filename;
        $tutor->save();

        return redirect('/admin/tutors')->with('success', 'Photo uploaded successfully.');
    }

}

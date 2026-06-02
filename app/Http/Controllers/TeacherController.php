<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('access_id', '2')
                     ->with(['profile.school']) // Eager load profile & school
                     ->where('id', '<>', Auth::id());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);
        $schools = School::orderBy('name')->get(); // Urutkan sekolah by nama

        return view('master.teacher', compact('users', 'schools'));
    }

    public function add(Request $request)
    {
        // Validasi
        $request->validate([
            'firstname' => 'required|string|max:255',
            'username' => ['required', Rule::unique('users')->ignore($request->id)],
            'email' => 'required|email',
            'school_id' => 'required|exists:schools,id',
            'password' => $request->id ? 'nullable|min:6' : 'required|min:6',
        ]);

        if ($request->has('id') && $request->id != "") {
            $user = User::find($request->id);
            $profile = Profile::where('user_id', $user->id)->first();
            $message = "Teacher data has been updated.";
        } else {
            $user = new User();
            $profile = new Profile();
            $message = "New teacher has been added.";
        }

        // Save User Data
        $user->access_id = '2'; // 2 = Teacher
        $user->name = $request->firstname . " " . $request->lastname;
        $user->username = $request->username;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Save Profile Data
        $profile->user_id = $user->id;
        $profile->first_name = $request->firstname;
        $profile->last_name = $request->lastname;
        $profile->email = $request->email;
        $profile->contacts = $request->contact;
        $profile->address = $request->address;
        $profile->gender = $request->gender;
        $profile->pin = $request->pin; // Registration Number
        $profile->school_id = $request->school_id;
        $profile->save();

        return redirect('/master/teacher')->with('message', $message);
    }

    public function delete($id)
    {
        $user = User::find($id);
        if ($user) {
            $profile = Profile::where('user_id', $id)->first();
            if ($profile) $profile->delete();
            $user->delete();
            
            return redirect('/master/teacher')->with('message', 'Teacher deleted successfully.');
        }
        return redirect('/master/teacher')->with('error', 'Teacher not found.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Exports\StudentExport;
use App\Imports\StudentImport;
use App\Models\Profile;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    // =========================================================================
    // MASTER DATA MANAGEMENT
    // =========================================================================

    public function index(Request $request)
    {
        $query = User::where('access_id', '3')
                     ->with(['profile.school'])
                     ->where('id', '<>', Auth::id());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);
        $schools = School::orderBy('name')->get();

        return view('master.student', compact('users', 'schools'));
    }

    public function add(Request $request)
    {
        // Validation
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
            $message = "Student data has been updated.";
        } else {
            $user = new User();
            $profile = new Profile();
            $message = "New student has been added.";
        }
        
        // Save User
        $user->access_id = '3'; // Student Access
        $user->name = $request->firstname . " " . $request->lastname;
        $user->username = $request->username;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Save Profile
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

        // Redirect Logic
        if ($request->has('edit_detail')) {
            return redirect('/master/school/' . $request->edit_detail)->with('message', $message);
        }
        return redirect('/master/student')->with('message', $message);
    }

    public function delete($id)
    {
        $user = User::find($id);
        if ($user) {
            $profile = Profile::where('user_id', $id)->first();
            if ($profile) $profile->delete();
            $user->delete();
            return redirect('/master/student')->with('message', 'Student deleted successfully.');
        }
        return redirect('/master/student')->with('error', 'Student not found.');
    }

    // =========================================================================
    // IMPORT / EXPORT
    // =========================================================================

    public function export()
    {
        return Excel::download(new StudentExport, 'students_template.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
            'school_id' => 'required|exists:schools,id'
        ]);

        $import = new StudentImport;
        Excel::import($import, $request->file('file'));
        
        $results = $import->data;
        foreach ($results as $result) {
            // Check existing user to avoid duplicate error
            $user = User::firstOrNew(['username' => $result['username']]);
            
            if (!$user->exists) {
                $user->access_id = 3;
                $user->name = $result['firstname'] . " " . $result['lastname'];
                $user->password = Hash::make($result['password']);
                $user->save();

                $profile = new Profile();
                $profile->user_id = $user->id;
                $profile->first_name = $result['firstname'];
                $profile->last_name = $result['lastname'];
                $profile->email = $result['email'];
                $profile->contacts = $result['contacts'];
                $profile->address = $result['address'];
                $profile->gender = $result['gender'];
                $profile->pin = $result['studentregistrationnumber'];
                $profile->school_id = $request->school_id;
                $profile->save();
            }
        }
        return redirect('/master/school/' . $request->school_id)->with('message', 'Students imported successfully.');
    }
}
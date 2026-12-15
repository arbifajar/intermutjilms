<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\User;

class SchoolController extends Controller
{
    public function index(Request $request) 
    {
        $query = app(\App\Services\SchoolAccess::class)->schools($request->user());

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(fn ($q) => $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('email', 'LIKE', "%{$searchTerm}%"));
        }

        $schools = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('master.school', compact('schools'));
    }

    public function add(Request $request) 
    {
        // Simple Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'address' => 'required|string|max:1000',
            'phone' => 'required|string|max:50',
        ]);

        if ($request->has('id') && $request->id != "") {
            $school = app(\App\Services\SchoolAccess::class)->authorizeSchool($request->user(), (int) $request->id);
            $message = "School data has been updated.";
        } else {
            abort_unless((int) $request->user()->access_id === 1, 403);
            $school = new School();
            $message = "New school has been added.";
        }

        $school->name = $request->name;
        $school->address = $request->address;
        $school->phone = $request->phone;
        $school->email = $request->email;
        $school->save();

        return redirect('/master/school')->with('message', $message);
    }

    public function delete($id) 
    {
        abort_unless((int) auth()->user()->access_id === 1, 403);
        $school = School::find($id);
        if ($school) {
            $school->delete();
            return redirect('/master/school')->with('message', 'School deleted successfully.');
        }
        return redirect('/master/school')->with('error', 'School not found.');
    }

    public function detail($id) 
    {
        $school = app(\App\Services\SchoolAccess::class)->authorizeSchool(auth()->user(), (int) $id);

        // Only students of the authorized school are exposed.
        $students = User::whereHas('profile', function($q) use ($id) {
            $q->where('school_id', $id);
        })->where('access_id', '3')->paginate(10);

        return view('master.detail_school', compact('school', 'students'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\School;
use App\Models\Subject;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    // Halaman Index: Menampilkan daftar Subject untuk dikelola
    public function index() 
    {
        // Eager loading count enrollments agar bisa ditampilkan di tabel
        $subjects = Subject::withCount('enrollments')->paginate(10);
        return view('enrollment.index', compact('subjects'));
    }

    // Halaman Detail: Mengelola Sekolah untuk Subject tertentu
    public function subject($id) 
    {
        $subject = Subject::findOrFail($id);
        
        // Ambil enrollment beserta data sekolahnya
        $enrollments = Enrollment::with('school')
                        ->where('subject_id', $id)
                        ->get();

        // Ambil sekolah yang BELUM terdaftar di subject ini (untuk dropdown modal)
        // Menggunakan whereDoesntHave untuk performa lebih baik dibanding whereNotIn array
        $schoolsAvailable = School::whereDoesntHave('enrollments', function($q) use ($id) {
            $q->where('subject_id', $id);
        })->orderBy('name')->get();

        return view('enrollment.subject', compact('subject', 'enrollments', 'schoolsAvailable'));
    }

    public function add(Request $request) 
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'school_id' => 'required|exists:schools,id',
        ]);

        // Cek duplikasi (meskipun sudah difilter di view, validasi backend tetap wajib)
        $exists = Enrollment::where('subject_id', $request->subject_id)
                            ->where('school_id', $request->school_id)
                            ->exists();

        if (!$exists) {
            $enroll = new Enrollment();
            $enroll->school_id = $request->school_id;
            $enroll->subject_id = $request->subject_id;
            $enroll->save();
            return redirect()->back()->with('message', 'School successfully enrolled to this subject.');
        }

        return redirect()->back()->with('error', 'School is already enrolled.');
    }

    public function delete($id) 
    {
        $enroll = Enrollment::find($id);
        if ($enroll) {
            $enroll->delete();
            return redirect()->back()->with('message', 'Enrollment removed successfully.');
        }
        return redirect()->back()->with('error', 'Enrollment not found.');
    }
}
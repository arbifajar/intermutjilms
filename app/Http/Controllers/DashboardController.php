<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Menggunakan count() langsung di database (jauh lebih cepat daripada mengambil semua data lalu menghitung array)
        $totalSchools = \App\Models\School::count();
        $totalStudents = \App\Models\User::where('access_id', '3')->count();
        $totalSubjects = \App\Models\Subject::count();
        $totalExams   = \App\Models\Exam::count();
        
        // Mengambil rata-rata poin, default 0 jika null
        $averagePoints = \App\Models\Answer::avg('user_points') ?? 0;

        // Mengambil sekolah beserta jumlah siswanya (Active Students)
        // Asumsi: Di model School ada relasi hasMany ke Profile, 
        // atau kita hitung manual via query builder jika relasi belum didefinisikan secara strict.
        // Ini solusi hybrid agar view tetap bersih:
        $schools = \App\Models\School::all();
        
        // Menyiapkan data tambahan untuk tabel (bisa dioptimalkan dengan withCount di model)
        foreach($schools as $school) {
            $school->student_count = \App\Models\User::whereHas('profile', function($q) use($school){
                $q->where('school_id', $school->id);
            })->where('access_id', '3')->count();
        }

        return view('dashboard.index', compact(
            'totalSchools', 
            'totalStudents', 
            'totalSubjects', 
            'totalExams', 
            'averagePoints', 
            'schools'
        ));
    }
}

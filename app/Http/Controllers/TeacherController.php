<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\School;
use App\Models\User;
use App\Services\ManagedStudent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $users = User::where('access_id', 2)->with('profile.school')
            ->when($request->filled('search'), fn ($q) => $q->where(fn ($search) => $search
                ->where('name', 'like', '%'.$request->search.'%')->orWhere('username', 'like', '%'.$request->search.'%')))
            ->latest()->paginate(10);
        $schools = School::orderBy('name')->get();
        return view('master.teacher', compact('users', 'schools'));
    }

    public function add(Request $request, ManagedStudent $writer)
    {
        $existing = $request->filled('id') ? User::where('access_id', 2)->findOrFail($request->id) : null;
        $data = $request->validate($writer->rules($existing));
        DB::transaction(function () use ($data, $writer, $existing) {
            $school = School::whereKey($data['school_id'])->lockForUpdate()->firstOrFail();
            $occupied = User::where('access_id', 2)->when($existing, fn ($q) => $q->where('id', '<>', $existing->id))
                ->whereHas('profile', fn ($q) => $q->where('school_id', $school->id))->exists();
            if ($occupied) {
                throw ValidationException::withMessages(['school_id' => 'Sekolah ini sudah memiliki guru manajer. Pindahkan atau hapus penugasan guru sebelumnya terlebih dahulu.']);
            }
            $writer->save($data, 2, $existing);
        });
        return redirect('/master/teacher')->with('message', 'Data guru disimpan.');
    }

    public function delete(int $id)
    {
        $user = User::where('access_id', 2)->findOrFail($id);
        DB::transaction(function () use ($user) {
            Profile::where('user_id', $user->id)->delete();
            $user->delete();
        });
        return redirect('/master/teacher')->with('message', 'Guru dihapus.');
    }
}

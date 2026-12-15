<?php

namespace App\Http\Controllers;

use App\Exports\StudentExport;
use App\Imports\StudentImport;
use App\Models\Profile;
use App\Services\ManagedStudent;
use App\Services\SchoolAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function index(Request $request, SchoolAccess $access)
    {
        $users = $access->students($request->user())->with('profile.school')
            ->when($request->filled('search'), fn ($q) => $q->where(fn ($search) => $search
                ->where('name', 'like', '%'.$request->search.'%')->orWhere('username', 'like', '%'.$request->search.'%')))
            ->latest()->paginate(10);
        $schools = $access->schools($request->user())->orderBy('name')->get();
        return view('master.student', compact('users', 'schools'));
    }

    public function add(Request $request, SchoolAccess $access, ManagedStudent $writer)
    {
        $existing = $request->filled('id') ? $access->authorizeStudent($request->user(), (int) $request->id) : null;
        $data = $request->validate($writer->rules($existing));
        $access->authorizeSchool($request->user(), (int) $data['school_id']);
        DB::transaction(fn () => $writer->save($data, 3, $existing));
        return redirect($request->has('edit_detail') ? '/master/school/'.$data['school_id'] : '/master/student')->with('message', 'Data siswa disimpan.');
    }

    public function delete(Request $request, int $id, SchoolAccess $access)
    {
        $user = $access->authorizeStudent($request->user(), $id);
        DB::transaction(function () use ($user) {
            Profile::where('user_id', $user->id)->delete();
            $user->delete();
        });
        return redirect('/master/student')->with('message', 'Siswa dihapus.');
    }

    public function export()
    {
        return Excel::download(new StudentExport(), 'students_template.xlsx');
    }

    public function import(Request $request, SchoolAccess $access, ManagedStudent $writer)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv|max:5120', 'school_id' => 'required|integer|exists:schools,id']);
        $access->authorizeSchool($request->user(), $request->integer('school_id'));
        $import = new StudentImport();
        Excel::import($import, $request->file('file'));
        $rows = collect($import->data)->map(fn ($row) => [
            'firstname' => $row['firstname'] ?? null, 'lastname' => $row['lastname'] ?? '',
            'username' => (string) ($row['username'] ?? ''), 'password' => (string) ($row['password'] ?? ''),
            'email' => $row['email'] ?? null, 'school_id' => $request->integer('school_id'),
            'contact' => (string) ($row['contacts'] ?? ''), 'address' => $row['address'] ?? '',
            'gender' => $row['gender'] ?? 'mechanics', 'pin' => (string) ($row['studentregistrationnumber'] ?? ''),
        ])->all();
        $rules = ['rows' => 'required|array|min:1|max:1000'];
        foreach ($writer->rules() as $field => $rule) {
            $rules['rows.*.'.$field] = $rule;
        }
        $rules['rows.*.username'][] = 'distinct';
        Validator::make(['rows' => $rows], $rules)->validate();
        DB::transaction(function () use ($rows, $writer) {
            foreach ($rows as $row) {
                $writer->save($row, 3);
            }
        });
        return redirect('/master/school/'.$request->integer('school_id'))->with('message', count($rows).' siswa berhasil diimpor.');
    }
}

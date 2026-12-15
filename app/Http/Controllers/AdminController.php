<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(Request $request) 
    {
        // Base Query: Hanya Access ID 1 (Admin) dan bukan user yang sedang login
        $query = User::where('access_id', '1')->where('id', '<>', Auth::id());

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            // Menggunakan group query agar logic OR tidak menimpa logic AND di atas
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('username', 'LIKE', "%{$searchTerm}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('master.admin', compact('users'));
    }

    public function add(Request $request) 
    {
        // Validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required', 
                'string', 
                'max:255',
                // Pastikan username unik, kecuali untuk user yang sedang diedit
                Rule::unique('users')->ignore($request->id),
            ],
            // Password required hanya saat create new
            'password' => $request->id ? 'nullable|min:6' : 'required|min:6',
        ]);

        if ($request->has('id') && $request->id != "") {
            $user = User::where('access_id', 1)->findOrFail($request->id);
            $message = "Administrator data has been updated.";
        } else {
            $user = new User();
            $user->access_id = '1'; // Force set as Admin
            $message = "New administrator has been added.";
        }

        $user->name = $request->name;
        $user->username = $request->username;
        
        // Hanya update password jika field diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect('/master/admin')->with('message', $message);
    }

    public function delete($id) 
    {
        abort_if((int) $id === (int) Auth::id(), 403, 'Akun yang sedang digunakan tidak dapat dihapus.');
        $user = User::where('access_id', 1)->findOrFail($id);
        if ($user) {
            $user->delete();
            return redirect('/master/admin')->with('message', 'Administrator deleted successfully.');
        }
        return redirect('/master/admin')->with('error', 'User not found.');
    }
}

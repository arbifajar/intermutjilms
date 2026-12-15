<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        // Ambil user yang sedang login beserta data profile dan sekolahnya
        $user = User::with(['profile.school'])->find(Auth::id());
        
        // Jika user belum punya data di tabel profile, buat instance kosong agar tidak error di view
        if (!$user->profile) {
            $user->setRelation('profile', new Profile());
        }

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = User::find(Auth::user()->id);
        // Validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', \Illuminate\Validation\Rule::unique('users')->ignore($user->id)],
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // Profile Validation
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contacts' => 'required|string|max:20',
            'gender' => 'required|in:male,female,mechanics', // Sesuai enum di DB
        ]);
        
        // 1. UPDATE TABLE USERS
        $user->name = $request->name;
        $user->username = $request->username;

        // Handle Avatar Upload
        if ($request->hasFile('avatar')) {
            // Hapus avatar lama jika ada (dan bukan default)
            if ($user->avatar && Storage::disk('public')->exists('avatars/' . $user->avatar)) {
                Storage::disk('public')->delete('avatars/' . $user->avatar);
            }
            
            $filename = time() . '_' . $request->file('avatar')->getClientOriginalName();
            $request->file('avatar')->storeAs('avatars', $filename, 'public');
            $user->avatar = $filename;
        }

        // Handle Password Change (Opsional)
        if ($request->filled('password')) {
            $request->validate(['password' => 'confirmed|min:6']);
            $user->password = Hash::make($request->password);
        }

        $user->save();
        // 2. UPDATE TABLE PROFILES
        // Cek apakah profile sudah ada atau buat baru
        $profile = Profile::where('user_id', $user->id)->first();
        if(!isset($profile->user_id)){
            $profile = new Profile();
            $profile->user_id = $user->id;
        }
        
        $profile->first_name = $request->first_name;
        $profile->last_name = $request->last_name;
        $profile->email = $request->email;
        $profile->contacts = $request->contacts;
        $profile->address = $request->address;
        $profile->gender = $request->gender;
        // school_id TIDAK DIUPDATE (sesuai request)
        
        $profile->save();
        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
}

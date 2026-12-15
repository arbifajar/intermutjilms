<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    function login() {
        return view('auth.login');
    }

    function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login?logout=success');
    }

    function process(Request $request) {
        $request->validate(['username' => 'required|string|max:255', 'password' => 'required|string']);
        $user = User::where('username', $request->username)->first();
        if (isset($user->password)) {
            if (Hash::check($request->password, $user->password)) {
                Auth::login($user, isset($request->remember));
                $request->session()->regenerate();
                return redirect('/');
            } else {
                return redirect('/login?error=password');
            }
            
        } else {
            return redirect('/login?error=username');
        }
    }
}

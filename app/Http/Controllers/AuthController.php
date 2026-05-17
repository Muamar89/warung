<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // dd($request->all());
        $credentials = $request->only('email', 'password');
        $user = User::where('email', $credentials['email'])->first();

        // dd($user);

        if ($user) {
            // Cek jika password adalah MD5 (lama)
            if (md5($credentials['password']) === $user->password) {
                // Migrasi ke bcrypt
                $user->password = Hash::make($credentials['password']);
                $user->save();
            }

            // Gunakan otentikasi Laravel
            if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
                return redirect()->intended('dashboard');
            }
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

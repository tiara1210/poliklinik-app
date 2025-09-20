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
        // Hapus $scredentials, pakai $credentials
        $credentials = $request->only('email', 'password');

        // Typo: Auth::attemp -> seharusnya attempt
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // tambah biar aman dari session fixation
            $user = Auth::user();
            if ($user->role == 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role == 'dokter') {
                return redirect()->route('dokter.dashboard');
            } else {
                return redirect()->route('pasien.dashboard');
            }
        }
        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama'     => ['required', 'string', 'max:225'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed'],
            'alamat'   => ['required', 'string', 'max:255'],
            'no_hp'    => ['required', 'numeric'],
            'no_ktp'   => ['required', 'numeric'],
        ]);

        User::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'alamat'   => $request->alamat,
            'no_hp'    => $request->no_hp,
            'no_ktp'   => $request->no_ktp,
            'role'     => 'pasien', // default pasien
        ]);

        // Typo: redirect()->router() -> harusnya redirect()->route()
        return redirect()->route('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

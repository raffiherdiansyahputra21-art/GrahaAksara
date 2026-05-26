<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }
 
    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
 
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
 
            $role = Auth::user()->role;
 
            if ($role === 'admin') {
                return redirect('/dash-admin');
            } elseif ($role === 'petugas') {
                return redirect('/dash-petugas'); // ← DIPERBAIKI
            } else {
                return redirect('/dashboard');
            }
        }
 
        return back()->with('error', 'Email atau password salah.');
    }

    // ======================
    // HALAMAN REGISTER
    // ======================
    public function daftar()
    {
        return view('daftar');
    }

    // ======================
    // PROSES REGISTER
    // ======================
    public function storeDaftar(Request $request)
    {
        $request->validate([
            'nama'     => 'required',
            'lokasi'   => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name'     => $request->nama,
            'lokasi'   => $request->lokasi,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        return redirect('/login')->with('success', 'Register berhasil, silakan login');
    }

    // ======================
    // LOGOUT
    // ======================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // ======================
    // UPDATE PROFIL
    // ======================
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email,' . Auth::id(),
            'lokasi'   => 'required',
            'password' => 'nullable|min:6'
        ]);

        $user = Auth::user();
        $user->name   = $request->name;
        $user->email  = $request->email;
        $user->lokasi = $request->lokasi;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui');
    }
}
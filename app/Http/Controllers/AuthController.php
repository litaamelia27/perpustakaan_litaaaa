<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // LOGIN FORM
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'Username' => 'required',
            'Password' => 'required',
        ]);

        $credentials = [
            'Username' => $request->Username,
            'password' => $request->Password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $role = Auth::user()->Role;

            if ($role === 'admin') {
                return redirect()->route('dashboard.admin');
            } elseif ($role === 'petugas') {
                return redirect()->route('dashboard.petugas');
            } elseif ($role === 'peminjam') {
                return redirect()->route('dashboard.peminjam');
            }

            return redirect('/');
        }

        return back()->withErrors(['Username' => 'Login gagal, cek Username atau Password']);
    }

    // REGISTER FORM
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // PROSES REGISTER
    public function register(Request $request)
    {
        $request->validate([
            'NamaLengkap' => 'required',
            'Username' => 'required|unique:users,Username',
            'Email' => 'required|email|unique:users,Email',
            'Password' => 'required|min:6|confirmed',
            'Role' => 'required|in:admin,petugas,peminjam',
        ]);

        $user = User::create([
            'NamaLengkap' => $request->NamaLengkap,
            'Username' => $request->Username,
            'Email' => $request->Email,
            'Password' => Hash::make($request->Password),
            'Role' => $request->Role,
        ]);

        Auth::login($user);

        if ($user->Role === 'admin') {
            return redirect()->route('dashboard.admin');
        } elseif ($user->Role === 'petugas') {
            return redirect()->route('dashboard.petugas');
        } else {
            return redirect()->route('dashboard.peminjam');
        }
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
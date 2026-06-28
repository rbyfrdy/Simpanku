<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ========================= LOGIN =========================

    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['auth' => 'Username atau password salah!'])->withInput();
        }

        session([
            'user_logged_in' => true,
            'username'        => $user->username,
        ]);

        return redirect()->route('dashboard')->with('success', 'Selamat datang kembali, ' . $user->username . '!');
    }

    // ========================= REGISTER =========================

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|min:3|max:50|unique:users,username|alpha_num',
            'password' => 'required|string|min:6',
            'email'    => 'nullable|email|max:100',
            'no_hp'    => 'nullable|string|max:20',
            'pekerjaan'=> 'nullable|string|max:100',
            'umur'     => 'nullable|integer|min:5|max:120',
        ], [
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Username sudah digunakan, coba yang lain.',
            'username.alpha_num' => 'Username hanya boleh huruf dan angka.',
            'username.min'       => 'Username minimal 3 karakter.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'email.email'        => 'Format email tidak valid.',
        ]);

        User::create([
            'username'      => $request->username,
            'password'      => Hash::make($request->password),
            'email'         => $request->email,
            'no_hp'         => $request->no_hp,
            'pekerjaan'     => $request->pekerjaan,
            'umur'          => $request->umur,
            'sumber_income' => $request->sumber_income,
            'alamat'        => $request->alamat,
            'motivasi'      => $request->motivasi,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login sekarang.');
    }

    // ========================= LOGOUT =========================

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('login')->with('success', 'Kamu telah logout. Sampai jumpa!');
    }
}

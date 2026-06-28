<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tabungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $username = session('username');
        $user     = User::where('username', $username)->firstOrFail();

        $totalSaldo      = (float) Tabungan::where('username', $username)->sum('jumlah');
        $totalTransaksi  = Tabungan::where('username', $username)->count();
        $totalTarget     = $user->targets()->count();

        return view('profile', compact('user', 'totalSaldo', 'totalTransaksi', 'totalTarget'));
    }

    public function update(Request $request)
    {
        $username = session('username');
        $user     = User::where('username', $username)->firstOrFail();

        $request->validate([
            'email'     => 'nullable|email|max:100',
            'no_hp'     => 'nullable|string|max:20',
            'pekerjaan' => 'nullable|string|max:100',
            'umur'      => 'nullable|integer|min:5|max:120',
            'password'  => 'nullable|string|min:6',
        ]);

        $data = [
            'email'         => $request->email,
            'no_hp'         => $request->no_hp,
            'pekerjaan'     => $request->pekerjaan,
            'umur'          => $request->umur,
            'sumber_income' => $request->sumber_income,
            'alamat'        => $request->alamat,
            'motivasi'      => $request->motivasi,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui! ✅');
    }
}

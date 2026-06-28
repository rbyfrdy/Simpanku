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
        $username       = session('username');
        $user           = User::where('username', $username)->firstOrFail();
        $totalSaldo     = (float) Tabungan::where('username', $username)->sum('jumlah');
        $totalTransaksi = Tabungan::where('username', $username)->count();
        $totalTarget    = $user->targets()->count();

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
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto.max'      => 'Ukuran foto maksimal 2MB.',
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

        // Upload foto
        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($user->foto) {
                $oldPath = public_path('uploads/foto/' . $user->foto);
                if (file_exists($oldPath)) unlink($oldPath);
            }

            $file     = $request->file('foto');
            $filename = $username . '_' . time() . '.' . $file->getClientOriginalExtension();

            // Buat folder kalau belum ada
            $uploadPath = public_path('uploads/foto');
            if (!file_exists($uploadPath)) mkdir($uploadPath, 0755, true);

            $file->move($uploadPath, $filename);
            $data['foto'] = $filename;
        }

        // Hapus foto
        if ($request->has('hapus_foto') && $request->hapus_foto == '1') {
            if ($user->foto) {
                $oldPath = public_path('uploads/foto/' . $user->foto);
                if (file_exists($oldPath)) unlink($oldPath);
            }
            $data['foto'] = null;
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui! ✅');
    }
    public function destroy(Request $request)
    {
        $request->validate([
            'konfirmasi_password' => 'required|string',
        ], [
            'konfirmasi_password.required' => 'Password wajib diisi untuk konfirmasi.',
        ]);

        $username = session('username');
        $user     = User::where('username', $username)->firstOrFail();

        // Cek password
        if (!\Illuminate\Support\Facades\Hash::check($request->konfirmasi_password, $user->password)) {
            return back()->withErrors(['konfirmasi_password' => 'Password salah! Akun tidak jadi dihapus.']);
        }

        // Hapus foto profil jika ada
        if ($user->foto) {
            $fotoPath = public_path('uploads/foto/' . $user->foto);
            if (file_exists($fotoPath)) unlink($fotoPath);
        }

        // Hapus semua data user (tabungan & target ikut terhapus karena CASCADE)
        $user->delete();

        // Hapus session
        $request->session()->flush();

        return redirect()->route('login')->with('success', 'Akun berhasil dihapus. Sampai jumpa! 👋');
    }
}
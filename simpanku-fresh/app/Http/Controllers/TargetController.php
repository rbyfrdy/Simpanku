<?php

namespace App\Http\Controllers;

use App\Models\TargetImpian;
use Illuminate\Http\Request;

class TargetController extends Controller
{
    public function index()
    {
        $username = session('username');
        $targets  = TargetImpian::where('username', $username)->orderByDesc('id')->get();

        foreach ($targets as $t) {
            $t->terkumpul_val = (float) $t->tabungan()->sum('jumlah');
            $t->persen_val    = $t->jumlah_target > 0
                ? min(($t->terkumpul_val / $t->jumlah_target) * 100, 100)
                : 0;
        }

        return view('target.index', compact('targets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'target_nama'   => 'required|string|max:150',
            'target_jumlah' => 'required|numeric|min:1',
            'jangka_waktu'  => 'required|integer|min:1',
        ], [
            'target_nama.required'   => 'Nama target wajib diisi.',
            'target_jumlah.required' => 'Jumlah target wajib diisi.',
            'jangka_waktu.required'  => 'Jangka waktu wajib diisi.',
        ]);

        TargetImpian::create([
            'username'      => session('username'),
            'nama_target'   => $request->target_nama,
            'jumlah_target' => $request->target_jumlah,
            'jangka_waktu'  => $request->jangka_waktu,
            'keterangan'    => $request->keterangan,
        ]);

        return redirect()->route('target.index')->with('success', 'Target impian berhasil ditambahkan! 🎯');
    }

    public function edit($id)
    {
        $username = session('username');
        $target   = TargetImpian::where('id', $id)->where('username', $username)->firstOrFail();
        return view('target.edit', compact('target'));
    }

    public function update(Request $request, $id)
    {
        $username = session('username');
        $target   = TargetImpian::where('id', $id)->where('username', $username)->firstOrFail();

        $request->validate([
            'target_nama'   => 'required|string|max:150',
            'target_jumlah' => 'required|numeric|min:1',
            'jangka_waktu'  => 'required|integer|min:1',
        ]);

        $target->update([
            'nama_target'   => $request->target_nama,
            'jumlah_target' => $request->target_jumlah,
            'jangka_waktu'  => $request->jangka_waktu,
            'keterangan'    => $request->keterangan,
        ]);

        return redirect()->route('target.index')->with('success', 'Target berhasil diperbarui! ✅');
    }

    public function destroy($id)
    {
        $username = session('username');
        TargetImpian::where('id', $id)->where('username', $username)->delete();
        return redirect()->route('target.index')->with('success', 'Target dihapus.');
    }
}

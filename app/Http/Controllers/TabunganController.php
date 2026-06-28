<?php

namespace App\Http\Controllers;

use App\Models\Tabungan;
use App\Models\TargetImpian;
use Illuminate\Http\Request;

class TabunganController extends Controller
{
    // ===================== TAMBAH TABUNGAN =====================

    public function addForm()
    {
        $username = session('username');
        $targets  = TargetImpian::where('username', $username)->get();
        return view('tabungan.add', compact('targets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:150',
            'jumlah'      => 'required|numeric|min:1',
            'kategori'    => 'required|in:Gaji,Tabungan,Bonus,Lainnya',
            'alokasi_bank'=> 'required|in:Cash,BCA,Mandiri,BRI,BNI,BSI,E-Wallet,Lainnya',
            'tanggal'     => 'required|date',
        ], [
            'nama.required'        => 'Nama transaksi wajib diisi.',
            'jumlah.required'      => 'Jumlah wajib diisi.',
            'jumlah.min'           => 'Jumlah minimal Rp 1.',
            'kategori.required'    => 'Pilih kategori.',
            'alokasi_bank.required'=> 'Pilih tempat penyimpanan.',
            'tanggal.required'     => 'Tanggal wajib diisi.',
        ]);

        $idTarget = ($request->id_target && $request->id_target !== '0') ? $request->id_target : null;

        Tabungan::create([
            'username'    => session('username'),
            'nama'        => $request->nama,
            'jumlah'      => $request->jumlah,
            'kategori'    => $request->kategori,
            'tanggal'     => $request->tanggal,
            'id_target'   => $idTarget,
            'alokasi_bank'=> $request->alokasi_bank,
        ]);

        return redirect()->route('dashboard')->with('success', 'Tabungan berhasil dicatat! 💰');
    }

    // ===================== TARIK DANA =====================

    public function tarikForm()
    {
        $username = session('username');

        $banks = Tabungan::where('username', $username)
            ->select('alokasi_bank', \Illuminate\Support\Facades\DB::raw('SUM(jumlah) as saldo'))
            ->groupBy('alokasi_bank')
            ->having('saldo', '>', 0)
            ->get();

        return view('tabungan.tarik', compact('banks'));
    }

    public function tarik(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:150',
            'jumlah'      => 'required|numeric|min:1',
            'alokasi_bank'=> 'required|string',
        ]);

        $username     = session('username');
        $bank         = $request->alokasi_bank;
        $jumlahTarik  = (float) $request->jumlah;

        // Cek saldo
        $saldoBank = (float) Tabungan::where('username', $username)
            ->where('alokasi_bank', $bank)
            ->sum('jumlah');

        if ($jumlahTarik > $saldoBank) {
            return back()->withErrors([
                'jumlah' => "Saldo di {$bank} tidak mencukupi. Sisa: Rp " . number_format($saldoBank, 0, ',', '.'),
            ])->withInput();
        }

        Tabungan::create([
            'username'    => $username,
            'nama'        => $request->nama,
            'jumlah'      => -$jumlahTarik,
            'kategori'    => 'Penarikan',
            'tanggal'     => now()->toDateString(),
            'id_target'   => null,
            'alokasi_bank'=> $bank,
        ]);

        return redirect()->route('dashboard')->with('success', 'Penarikan dana berhasil! 💸');
    }

    // ===================== EDIT TABUNGAN =====================

    public function edit($id)
    {
        $username = session('username');
        $tabungan = Tabungan::where('id', $id)->where('username', $username)->firstOrFail();
        $targets  = TargetImpian::where('username', $username)->get();
        return view('tabungan.edit', compact('tabungan', 'targets'));
    }

    public function update(Request $request, $id)
    {
        $username = session('username');
        $tabungan = Tabungan::where('id', $id)->where('username', $username)->firstOrFail();

        $request->validate([
            'nama'        => 'required|string|max:150',
            'jumlah'      => 'required|numeric',
            'kategori'    => 'required|in:Gaji,Tabungan,Bonus,Lainnya,Penarikan',
            'alokasi_bank'=> 'required|in:Cash,BCA,Mandiri,BRI,BNI,BSI,E-Wallet,Lainnya',
            'tanggal'     => 'required|date',
        ]);

        $idTarget = ($request->id_target && $request->id_target !== '0') ? $request->id_target : null;

        $tabungan->update([
            'nama'        => $request->nama,
            'jumlah'      => $request->jumlah,
            'kategori'    => $request->kategori,
            'tanggal'     => $request->tanggal,
            'id_target'   => $idTarget,
            'alokasi_bank'=> $request->alokasi_bank,
        ]);

        return redirect()->route('dashboard')->with('success', 'Transaksi berhasil diperbarui! ✅');
    }

    public function destroy($id)
    {
        $username = session('username');
        Tabungan::where('id', $id)->where('username', $username)->delete();
        return redirect()->back()->with('success', 'Transaksi berhasil dihapus!');
    }
}

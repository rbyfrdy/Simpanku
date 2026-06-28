<?php

namespace App\Http\Controllers;

use App\Models\Tabungan;
use App\Models\TargetImpian;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $username  = session('username');
        $bulanIni  = now()->month;
        $tahunIni  = now()->year;

        // 1. Total saldo keseluruhan
        $totalSaldo = Tabungan::where('username', $username)->sum('jumlah');

        // 2. Pemasukan bulan ini
        $totalBulanIni = Tabungan::where('username', $username)
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->where('jumlah', '>', 0)
            ->sum('jumlah');

        // 3. Target impian beserta progress
        $targets = TargetImpian::where('username', $username)
            ->with('tabungan')
            ->orderBy('id', 'asc')
            ->get();

        foreach ($targets as $t) {
            $t->terkumpul_val = (float) $t->tabungan->sum('jumlah');
            $t->persen_val    = $t->jumlah_target > 0
                ? min(($t->terkumpul_val / $t->jumlah_target) * 100, 100)
                : 0;
            $sisa = $t->jumlah_target - $t->terkumpul_val;
            $t->per_bulan_val = ($sisa > 0 && $t->jangka_waktu > 0)
                ? ceil($sisa / $t->jangka_waktu)
                : 0;
        }

        // 4. Data grafik harian bulan ini
        $chartData = Tabungan::where('username', $username)
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->where('jumlah', '>', 0)
            ->select(DB::raw('DATE(tanggal) as tgl'), DB::raw('SUM(jumlah) as total'))
            ->groupBy('tgl')
            ->orderBy('tgl')
            ->get();

        $tanggalChart = $chartData->pluck('tgl')->map(fn($d) => \Carbon\Carbon::parse($d)->translatedFormat('d M'))->toArray();
        $jumlahChart  = $chartData->pluck('total')->map(fn($v) => (int) $v)->toArray();

        // 5. Riwayat 5 transaksi terakhir
        $riwayat = Tabungan::where('username', $username)
            ->with('target')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'username', 'totalSaldo', 'totalBulanIni',
            'targets', 'tanggalChart', 'jumlahChart', 'riwayat'
        ));
    }
}

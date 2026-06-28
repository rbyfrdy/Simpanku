<?php

namespace App\Http\Controllers;

use App\Models\Tabungan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $username = session('username');
        $tahunIni = now()->year;

        // Ambil semua tahun yang punya transaksi
        $daftarTahun = Tabungan::where('username', $username)
            ->selectRaw('YEAR(tanggal) as tahun')
            ->groupBy('tahun')
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->toArray();

        $tahunDipilih    = (int) $request->get('tahun', $tahunIni);
        $tahunSebelumnya = $tahunDipilih - 1;
        $tahunBanding    = (int) $request->get('tahun_banding', $tahunSebelumnya);

        $getBulanan = function (int $tahun) use ($username): array {
            $raw = Tabungan::where('username', $username)
                ->whereYear('tanggal', $tahun)
                ->select(DB::raw('MONTH(tanggal) as bulan'), DB::raw('SUM(jumlah) as total'))
                ->groupBy('bulan')
                ->pluck('total', 'bulan')
                ->toArray();
            $data = [];
            for ($i = 1; $i <= 12; $i++) $data[$i] = (float) ($raw[$i] ?? 0);
            return $data;
        };

        $getSummary = function (int $tahun) use ($username): array {
            $pemasukan = (float) Tabungan::where('username', $username)->whereYear('tanggal', $tahun)->where('jumlah', '>', 0)->sum('jumlah');
            $penarikan = abs((float) Tabungan::where('username', $username)->whereYear('tanggal', $tahun)->where('jumlah', '<', 0)->sum('jumlah'));
            $jumlah    = Tabungan::where('username', $username)->whereYear('tanggal', $tahun)->count();
            return ['pemasukan' => $pemasukan, 'penarikan' => $penarikan, 'net' => $pemasukan - $penarikan, 'jumlah' => $jumlah];
        };

        $monthlyData    = $getBulanan($tahunDipilih);
        $monthlyBanding = $getBulanan($tahunBanding);
        $summaryDipilih = $getSummary($tahunDipilih);
        $summaryBanding = $getSummary($tahunBanding);

        $totalSemua     = (float) Tabungan::where('username', $username)->sum('jumlah');
        $totalPemasukan = $summaryDipilih['pemasukan'];
        $totalPenarikan = $summaryDipilih['penarikan'];
        $bulanAktif     = count(array_filter($monthlyData, fn($v) => $v > 0));
        $rataRata       = $bulanAktif > 0 ? ($totalPemasukan / $bulanAktif) : 0;

        $perBank = Tabungan::where('username', $username)
            ->whereYear('tanggal', $tahunDipilih)
            ->select('alokasi_bank', DB::raw('SUM(jumlah) as saldo'))
            ->groupBy('alokasi_bank')->having('saldo', '>', 0)->get();

        $semuaTransaksi = Tabungan::where('username', $username)
            ->whereYear('tanggal', $tahunDipilih)
            ->with('target')->orderByDesc('tanggal')->orderByDesc('id')->get();

        $perubahanBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $cur  = $monthlyData[$i];
            $prev = $monthlyBanding[$i];
            $pct  = $prev > 0 ? round((($cur - $prev) / $prev) * 100, 1) : ($cur > 0 ? null : 0);
            $perubahanBulanan[$i] = ['cur' => $cur, 'prev' => $prev, 'pct' => $pct];
        }

        $namaBulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

        return view('laporan', compact(
            'username', 'tahunIni', 'tahunDipilih', 'tahunBanding',
            'daftarTahun', 'totalSemua', 'rataRata',
            'monthlyData', 'monthlyBanding', 'namaBulan',
            'totalPemasukan', 'totalPenarikan',
            'summaryDipilih', 'summaryBanding',
            'perubahanBulanan', 'perBank', 'semuaTransaksi'
        ));
    }
}
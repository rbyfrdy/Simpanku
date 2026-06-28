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

        // Tahun yang dipilih (default: tahun ini)
        $tahunDipilih = (int) $request->get('tahun', $tahunIni);

        // Tahun pembanding (default: tahun sebelumnya jika ada)
        $tahunSebelumnya = $tahunDipilih - 1;
        $tahunBanding    = (int) $request->get('tahun_banding', $tahunSebelumnya);

        // ─── Helper: data bulanan per tahun ───────────────────────────
        $getBulanan = function (int $tahun) use ($username): array {
            $raw = Tabungan::where('username', $username)
                ->whereYear('tanggal', $tahun)
                ->select(DB::raw('MONTH(tanggal) as bulan'), DB::raw('SUM(jumlah) as total'))
                ->groupBy('bulan')
                ->pluck('total', 'bulan')
                ->toArray();

            $data = [];
            for ($i = 1; $i <= 12; $i++) {
                $data[$i] = (float) ($raw[$i] ?? 0);
            }
            return $data;
        };

        $getSummary = function (int $tahun) use ($username): array {
            $pemasukan = (float) Tabungan::where('username', $username)
                ->whereYear('tanggal', $tahun)->where('jumlah', '>', 0)->sum('jumlah');
            $penarikan = abs((float) Tabungan::where('username', $username)
                ->whereYear('tanggal', $tahun)->where('jumlah', '<', 0)->sum('jumlah'));
            $jumlah    = Tabungan::where('username', $username)
                ->whereYear('tanggal', $tahun)->count();
            return [
                'pemasukan' => $pemasukan,
                'penarikan' => $penarikan,
                'net'       => $pemasukan - $penarikan,
                'jumlah'    => $jumlah,
            ];
        };

        // ─── Data tahun dipilih ────────────────────────────────────────
        $monthlyData   = $getBulanan($tahunDipilih);
        $summaryDipilih = $getSummary($tahunDipilih);

        // ─── Data tahun banding ────────────────────────────────────────
        $monthlyBanding  = $getBulanan($tahunBanding);
        $summaryBanding  = $getSummary($tahunBanding);

        // ─── Total keseluruhan (semua waktu) ───────────────────────────
        $totalSemua     = (float) Tabungan::where('username', $username)->sum('jumlah');
        $totalPemasukan = $summaryDipilih['pemasukan'];
        $totalPenarikan = $summaryDipilih['penarikan'];

        $bulanAktif = count(array_filter($monthlyData, fn($v) => $v > 0));
        $rataRata   = $bulanAktif > 0 ? ($totalPemasukan / $bulanAktif) : 0;

        // ─── Saldo per bank (tahun dipilih) ───────────────────────────
        $perBank = Tabungan::where('username', $username)
            ->whereYear('tanggal', $tahunDipilih)
            ->select('alokasi_bank', DB::raw('SUM(jumlah) as saldo'))
            ->groupBy('alokasi_bank')
            ->having('saldo', '>', 0)
            ->get();

        // ─── Semua transaksi (tahun dipilih) ──────────────────────────
        $semuaTransaksi = Tabungan::where('username', $username)
            ->whereYear('tanggal', $tahunDipilih)
            ->with('target')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        // ─── Perubahan YoY per bulan ───────────────────────────────────
        $perubahanBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $cur  = $monthlyData[$i];
            $prev = $monthlyBanding[$i];
            if ($prev > 0) {
                $pct = round((($cur - $prev) / $prev) * 100, 1);
            } elseif ($cur > 0) {
                $pct = null; // baru ada di tahun ini
            } else {
                $pct = 0;
            }
            $perubahanBulanan[$i] = [
                'cur'  => $cur,
                'prev' => $prev,
                'pct'  => $pct,
            ];
        }

        $namaBulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

        return view('laporan', compact(
            'username', 'tahunIni', 'tahunDipilih', 'tahunBanding',
            'daftarTahun', 'totalSemua', 'rataRata',
            'monthlyData', 'monthlyBanding', 'namaBulan',
            'totalPemasukan', 'totalPenarikan',
            'summaryDipilih', 'summaryBanding',
            'perubahanBulanan',
            'perBank', 'semuaTransaksi'
        ));
    }
}

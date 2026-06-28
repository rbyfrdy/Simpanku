@extends('layouts.app')
@section('title', 'Dashboard')

@section('extra-styles')
<style>
.stats-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(260px,1fr)); gap:18px; margin-bottom:24px; }
.stat-card { position:relative; overflow:hidden; }
.stat-card .icon { position:absolute; right:20px; top:50%; transform:translateY(-50%); font-size:40px; opacity:.18; }
.stat-card .stat-value { font-size:26px; font-weight:800; }

.target-card .progress-info { display:flex; justify-content:space-between; font-size:12px; color:var(--muted); margin-top:7px; }
.target-tip { font-size:11px; color:var(--yellow); margin-top:6px; font-weight:500; }
.target-done { font-size:11px; color:var(--green); margin-top:6px; font-weight:600; }

.chart-wrap { height:260px; }
.main-grid { display:grid; grid-template-columns:1.6fr 1fr; gap:20px; margin-bottom:20px; }
@media(max-width:900px) { .main-grid { grid-template-columns:1fr; } }

.empty-state { text-align:center; padding:40px 20px; }
.empty-state .empty-icon { font-size:48px; margin-bottom:12px; }
.empty-state p { color:var(--muted); font-size:13px; }
</style>
@endsection

@section('content')
<div class="container">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1>Halo, {{ $username }}! 👋</h1>
            <p>Pantau terus perkembangan tabunganmu hari ini.</p>
        </div>
        <a href="{{ route('profile') }}" class="btn btn-ghost btn-sm">👤 Profil Saya</a>
    </div>

    {{-- Stats Widget --}}
    <div class="stats-grid">
        {{-- Total Saldo --}}
        <div class="card stat-card" style="border-left:3px solid var(--accent);">
            <div class="stat-label">💰 Total Saldo</div>
            <div class="stat-value" style="color:var(--accent);">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</div>
            <div class="stat-sub">Seluruh tabungan kamu</div>
            <div class="icon">💰</div>
        </div>

        {{-- Masuk Bulan Ini --}}
        <div class="card stat-card" style="border-left:3px solid var(--green);">
            <div class="stat-label">📈 Masuk Bulan Ini</div>
            <div class="stat-value" style="color:var(--green);">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</div>
            <div class="stat-sub">{{ now()->translatedFormat('F Y') }}</div>
            <div class="icon">📈</div>
        </div>

        {{-- Target Impian --}}
        @if($targets->count() > 0)
            @foreach($targets->take(2) as $t)
            <div class="card stat-card target-card" style="border-left:3px solid var(--yellow);">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                    <div class="stat-label">🎯 {{ $t->nama_target }}</div>
                    <a href="{{ route('target.edit', $t->id) }}" class="btn btn-ghost btn-sm" style="padding:4px 10px;font-size:11px;">Edit</a>
                </div>
                <div class="progress-wrap">
                    <div class="progress-fill" style="width:{{ $t->persen_val }}%;"></div>
                </div>
                <div class="target-card .progress-info">
                    <span>Rp {{ number_format($t->terkumpul_val, 0, ',', '.') }}</span>
                    <span>{{ round($t->persen_val, 1) }}%</span>
                    <span>Rp {{ number_format($t->jumlah_target, 0, ',', '.') }}</span>
                </div>
                @if($t->terkumpul_val >= $t->jumlah_target)
                    <div class="target-done">✅ Target Tercapai!</div>
                @elseif($t->per_bulan_val > 0)
                    <div class="target-tip">⏱ {{ $t->jangka_waktu }} bulan | 💡 Tabung Rp {{ number_format($t->per_bulan_val, 0, ',', '.') }}/bln</div>
                @endif
            </div>
            @endforeach
        @else
            <div class="card" style="display:flex;flex-direction:column;align-items:center;justify-content:center;padding:30px;text-align:center;border-left:3px solid var(--border);">
                <div style="font-size:36px;margin-bottom:10px;">🎯</div>
                <p style="color:var(--muted);font-size:13px;margin-bottom:14px;">Belum ada target impian</p>
                <a href="{{ route('target.index') }}" class="btn btn-primary btn-sm">+ Buat Impian</a>
            </div>
        @endif
    </div>

    {{-- Main Content --}}
    <div class="main-grid">

        {{-- Grafik --}}
        <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <div style="font-size:15px;font-weight:700;">📊 Statistik Bulan Ini</div>
                <span class="badge badge-blue">{{ now()->translatedFormat('F') }}</span>
            </div>
            <div class="chart-wrap">
                <canvas id="lineChart"></canvas>
            </div>
        </div>

        {{-- Riwayat --}}
        <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                <div style="font-size:15px;font-weight:700;">🕒 Riwayat Terakhir</div>
            </div>

            @if($riwayat->count() > 0)
                @foreach($riwayat as $r)
                @php
                    $isMinus = $r->jumlah < 0;
                    $amountColor = $isMinus ? 'var(--red)' : 'var(--green)';
                    $sign = $isMinus ? '' : '+';
                    $iconMap = ['Gaji'=>'💼','Tabungan'=>'🏦','Bonus'=>'🎁','Penarikan'=>'💸','Lainnya'=>'📌'];
                    $bgMap = ['Gaji'=>'rgba(34,211,164,.12)','Tabungan'=>'rgba(59,158,255,.12)','Bonus'=>'rgba(247,201,72,.12)','Penarikan'=>'rgba(249,96,96,.12)','Lainnya'=>'rgba(136,153,180,.12)'];
                    $icon = $iconMap[$r->kategori] ?? '📌';
                    $bg   = $bgMap[$r->kategori] ?? 'rgba(136,153,180,.12)';
                @endphp
                <div class="history-item">
                    <div style="display:flex;align-items:center;flex:1;min-width:0;">
                        <div class="history-icon" style="background:{{ $bg }};">{{ $icon }}</div>
                        <div class="history-info">
                            <div class="name">{{ $r->nama }}</div>
                            <div class="history-badges">
                                <span class="badge badge-blue" style="font-size:10px;">{{ $r->target?->nama_target ?? 'Umum' }}</span>
                                <span class="badge badge-green" style="font-size:10px;">{{ $r->alokasi_bank }}</span>
                            </div>
                        </div>
                    </div>
                    <div style="text-align:right;margin-left:10px;">
                        <div class="history-amount" style="color:{{ $amountColor }};">{{ $sign }}{{ number_format(abs($r->jumlah), 0, ',', '.') }}</div>
                        <div>
                            <a href="{{ route('tabungan.edit', $r->id) }}" style="font-size:10px;color:var(--accent);text-decoration:none;">✏️</a>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <p>Belum ada riwayat transaksi.</p>
                    <a href="{{ route('tabungan.add') }}" class="btn btn-green btn-sm" style="margin-top:12px;display:inline-flex;">+ Catat Sekarang</a>
                </div>
            @endif

            <a href="{{ route('laporan') }}" style="display:block;text-align:center;margin-top:18px;color:var(--accent);font-size:12.5px;text-decoration:none;font-weight:600;">Lihat Laporan Lengkap →</a>
        </div>

    </div>

    {{-- Quick Actions --}}
    <div class="card" style="margin-bottom:20px;">
        <div style="font-size:14px;font-weight:700;margin-bottom:16px;">⚡ Aksi Cepat</div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="{{ route('tabungan.add') }}" class="btn btn-green">+ Catat Tabungan</a>
            <a href="{{ route('tabungan.tarik') }}" class="btn btn-red">− Tarik Dana</a>
            <a href="{{ route('target.index') }}" class="btn btn-ghost">🎯 Kelola Target</a>
            <a href="{{ route('laporan') }}" class="btn btn-ghost">📊 Lihat Laporan</a>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
const ctx = document.getElementById('lineChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($tanggalChart) !!},
        datasets: [{
            label: 'Uang Masuk',
            data: {!! json_encode($jumlahChart) !!},
            borderColor: '#3b9eff',
            borderWidth: 2.5,
            tension: 0.4,
            fill: true,
            backgroundColor: 'rgba(59,158,255,0.08)',
            pointBackgroundColor: '#3b9eff',
            pointRadius: 4,
            pointHoverRadius: 6,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(38,51,73,0.6)' },
                ticks: { color: '#8899b4', font: { family: 'Poppins' },
                    callback: v => 'Rp' + (v >= 1e6 ? (v/1e6)+'jt' : (v >= 1e3 ? (v/1e3)+'rb' : v))
                }
            },
            x: { grid: { display: false }, ticks: { color: '#8899b4', font: { family: 'Poppins' } } }
        }
    }
});
</script>
@endsection

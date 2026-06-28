@extends('layouts.app')
@section('title', 'Laporan Tabungan')

@section('extra-styles')
<style>
.laporan-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; margin-bottom:24px; }
.chart-bar-wrap { height:320px; }
.month-status-ok  { color:var(--green);  font-weight:600; font-size:13px; }
.month-status-nil { color:var(--muted);  font-size:13px; }
.amount-positive  { color:var(--green);  font-weight:600; }
.amount-negative  { color:var(--red);    font-weight:600; }

/* ── Year-over-Year section ─────────────────────────── */
.yoy-header {
    display:flex; align-items:center; justify-content:space-between;
    flex-wrap:wrap; gap:12px; margin-bottom:20px;
}
.yoy-filter { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
.yoy-filter select {
    background:var(--bg-card,#1a2436); color:var(--text,#e0e8f5);
    border:1px solid rgba(255,255,255,.12); border-radius:8px;
    padding:7px 12px; font-size:13px; cursor:pointer;
}
.yoy-filter .btn { padding:7px 16px; font-size:13px; }

.yoy-summary { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:14px; margin-bottom:24px; }
.yoy-card {
    background:var(--bg-card,#1a2436); border-radius:12px; padding:16px 18px;
    border:1px solid rgba(255,255,255,.07);
}
.yoy-card .label { font-size:12px; color:var(--muted,#8899b4); margin-bottom:6px; }
.yoy-card .val-main { font-size:18px; font-weight:700; }
.yoy-card .val-sub  { font-size:12px; color:var(--muted,#8899b4); margin-top:4px; }
.yoy-card .badge-up   { background:rgba(34,197,94,.15);  color:#22c55e; border-radius:6px; padding:2px 8px; font-size:11px; font-weight:600; }
.yoy-card .badge-down { background:rgba(239,68,68,.15);  color:#ef4444; border-radius:6px; padding:2px 8px; font-size:11px; font-weight:600; }
.yoy-card .badge-same { background:rgba(148,163,184,.1); color:#94a3b8; border-radius:6px; padding:2px 8px; font-size:11px; font-weight:600; }
.yoy-card .badge-new  { background:rgba(59,130,246,.15); color:#3b82f6; border-radius:6px; padding:2px 8px; font-size:11px; font-weight:600; }

.yoy-table th, .yoy-table td { text-align:right; }
.yoy-table th:first-child, .yoy-table td:first-child { text-align:left; }
.yoy-table .delta-up   { color:#22c55e; font-size:12px; }
.yoy-table .delta-down { color:#ef4444; font-size:12px; }
.yoy-table .delta-same { color:#94a3b8; font-size:12px; }
.yoy-table .delta-new  { color:#3b82f6; font-size:12px; }

@media print {
    .navbar, .no-print { display:none!important; }
    body { background:#fff!important; color:#000!important; }
    .card { border:1px solid #ddd!important; box-shadow:none!important; background:#fff!important; }
    th, td { border-bottom:1px solid #ddd!important; }
    .yoy-filter { display:none!important; }
}
</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>📊 Laporan Tahun {{ $tahunDipilih }}</h1>
            <p>Rekapitulasi tabungan & perbandingan tahun ke tahun.</p>
        </div>
        <button onclick="window.print()" class="btn btn-primary no-print">🖨️ Cetak Laporan</button>
    </div>

    {{-- Summary Stats --}}
    <div class="laporan-stats">
        <div class="card" style="border-left:3px solid var(--accent);">
            <div class="stat-label">Total Saldo (Semua Waktu)</div>
            <div class="stat-value" style="color:var(--accent);">Rp {{ number_format($totalSemua, 0, ',', '.') }}</div>
        </div>
        <div class="card" style="border-left:3px solid var(--green);">
            <div class="stat-label">Pemasukan {{ $tahunDipilih }}</div>
            <div class="stat-value" style="color:var(--green);font-size:22px;">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        </div>
        <div class="card" style="border-left:3px solid var(--red);">
            <div class="stat-label">Penarikan {{ $tahunDipilih }}</div>
            <div class="stat-value" style="color:var(--red);font-size:22px;">Rp {{ number_format($totalPenarikan, 0, ',', '.') }}</div>
        </div>
        <div class="card" style="border-left:3px solid var(--yellow);">
            <div class="stat-label">Rata-rata / Bulan</div>
            <div class="stat-value" style="color:var(--yellow);font-size:22px;">Rp {{ number_format($rataRata, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         SEKSI: PERBANDINGAN TAHUN KE TAHUN
    ══════════════════════════════════════════════════════════ --}}
    <div class="card" style="margin-bottom:24px;">

        {{-- Filter --}}
        <div class="yoy-header">
            <div style="font-size:15px;font-weight:700;">📆 Perbandingan Tahun ke Tahun</div>
            <form method="GET" action="{{ route('laporan') }}" class="yoy-filter no-print">
                <label style="font-size:13px;color:var(--muted);">Tahun:</label>
                <select name="tahun">
                    @foreach($daftarTahun as $t)
                        <option value="{{ $t }}" {{ $t == $tahunDipilih ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                    @if(!in_array($tahunDipilih, $daftarTahun))
                        <option value="{{ $tahunDipilih }}" selected>{{ $tahunDipilih }}</option>
                    @endif
                </select>
                <label style="font-size:13px;color:var(--muted);">vs:</label>
                <select name="tahun_banding">
                    @foreach($daftarTahun as $t)
                        <option value="{{ $t }}" {{ $t == $tahunBanding ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                    @if(!in_array($tahunBanding, $daftarTahun))
                        <option value="{{ $tahunBanding }}" selected>{{ $tahunBanding }}</option>
                    @endif
                </select>
                <button type="submit" class="btn btn-primary">Tampilkan</button>
            </form>
        </div>

        {{-- YoY Summary Cards --}}
        @php
            $pctPemasukan = $summaryBanding['pemasukan'] > 0
                ? round((($summaryDipilih['pemasukan'] - $summaryBanding['pemasukan']) / $summaryBanding['pemasukan']) * 100, 1)
                : null;
            $pctPenarikan = $summaryBanding['penarikan'] > 0
                ? round((($summaryDipilih['penarikan'] - $summaryBanding['penarikan']) / $summaryBanding['penarikan']) * 100, 1)
                : null;
            $pctNet = $summaryBanding['net'] != 0
                ? round((($summaryDipilih['net'] - $summaryBanding['net']) / abs($summaryBanding['net'])) * 100, 1)
                : null;
            $pctTx  = $summaryBanding['jumlah'] > 0
                ? round((($summaryDipilih['jumlah'] - $summaryBanding['jumlah']) / $summaryBanding['jumlah']) * 100, 1)
                : null;

            $badgeClass = fn($pct, $inverse=false) => match(true) {
                $pct === null   => 'badge-new',
                $pct > 0        => ($inverse ? 'badge-down' : 'badge-up'),
                $pct < 0        => ($inverse ? 'badge-up'   : 'badge-down'),
                default         => 'badge-same',
            };
            $arrowIcon = fn($pct, $inverse=false) => match(true) {
                $pct === null   => '🆕',
                $pct > 0        => ($inverse ? '▼' : '▲'),
                $pct < 0        => ($inverse ? '▲' : '▼'),
                default         => '→',
            };
        @endphp

        <div class="yoy-summary">
            {{-- Pemasukan --}}
            <div class="yoy-card">
                <div class="label">Total Pemasukan</div>
                <div class="val-main" style="color:var(--green);">Rp {{ number_format($summaryDipilih['pemasukan'], 0, ',', '.') }}</div>
                <div class="val-sub">{{ $tahunBanding }}: Rp {{ number_format($summaryBanding['pemasukan'], 0, ',', '.') }}</div>
                <div style="margin-top:8px;">
                    <span class="{{ $badgeClass($pctPemasukan) }}">
                        {{ $arrowIcon($pctPemasukan) }}
                        {{ $pctPemasukan !== null ? abs($pctPemasukan).'%' : 'Baru' }}
                    </span>
                </div>
            </div>

            {{-- Penarikan --}}
            <div class="yoy-card">
                <div class="label">Total Penarikan</div>
                <div class="val-main" style="color:var(--red);">Rp {{ number_format($summaryDipilih['penarikan'], 0, ',', '.') }}</div>
                <div class="val-sub">{{ $tahunBanding }}: Rp {{ number_format($summaryBanding['penarikan'], 0, ',', '.') }}</div>
                <div style="margin-top:8px;">
                    <span class="{{ $badgeClass($pctPenarikan, true) }}">
                        {{ $arrowIcon($pctPenarikan, true) }}
                        {{ $pctPenarikan !== null ? abs($pctPenarikan).'%' : 'Baru' }}
                    </span>
                </div>
            </div>

            {{-- Net --}}
            <div class="yoy-card">
                <div class="label">Net (Masuk − Tarik)</div>
                <div class="val-main" style="color:{{ $summaryDipilih['net'] >= 0 ? 'var(--green)' : 'var(--red)' }};">
                    Rp {{ number_format($summaryDipilih['net'], 0, ',', '.') }}
                </div>
                <div class="val-sub">{{ $tahunBanding }}: Rp {{ number_format($summaryBanding['net'], 0, ',', '.') }}</div>
                <div style="margin-top:8px;">
                    <span class="{{ $badgeClass($pctNet) }}">
                        {{ $arrowIcon($pctNet) }}
                        {{ $pctNet !== null ? abs($pctNet).'%' : 'Baru' }}
                    </span>
                </div>
            </div>

            {{-- Jumlah Transaksi --}}
            <div class="yoy-card">
                <div class="label">Jumlah Transaksi</div>
                <div class="val-main">{{ number_format($summaryDipilih['jumlah']) }} transaksi</div>
                <div class="val-sub">{{ $tahunBanding }}: {{ number_format($summaryBanding['jumlah']) }} transaksi</div>
                <div style="margin-top:8px;">
                    <span class="{{ $badgeClass($pctTx) }}">
                        {{ $arrowIcon($pctTx) }}
                        {{ $pctTx !== null ? abs($pctTx).'%' : 'Baru' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Grafik Perbandingan --}}
        <div class="chart-bar-wrap" style="margin-bottom:24px;">
            <canvas id="yoyChart"></canvas>
        </div>

        {{-- Tabel Perbandingan Bulanan --}}
        <div style="font-size:14px;font-weight:700;margin-bottom:14px;">📋 Rincian Bulanan: {{ $tahunDipilih }} vs {{ $tahunBanding }}</div>
        <div class="table-wrap">
            <table class="yoy-table">
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>{{ $tahunBanding }}</th>
                        <th>{{ $tahunDipilih }}</th>
                        <th>Selisih (Rp)</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($perubahanBulanan as $i => $row)
                    @php
                        $selisih = $row['cur'] - $row['prev'];
                        $pctRow  = $row['pct'];
                    @endphp
                    <tr>
                        <td style="font-weight:500;">{{ $namaBulan[$i-1] }}</td>
                        <td style="color:var(--muted);">
                            {{ $row['prev'] > 0 ? 'Rp '.number_format($row['prev'], 0, ',', '.') : '—' }}
                        </td>
                        <td class="{{ $row['cur'] > 0 ? 'amount-positive' : '' }}">
                            {{ $row['cur'] > 0 ? 'Rp '.number_format($row['cur'], 0, ',', '.') : '—' }}
                        </td>
                        <td class="{{ $selisih > 0 ? 'amount-positive' : ($selisih < 0 ? 'amount-negative' : '') }}">
                            @if($row['cur'] > 0 || $row['prev'] > 0)
                                {{ $selisih >= 0 ? '+' : '' }}Rp {{ number_format($selisih, 0, ',', '.') }}
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if($pctRow === null && $row['cur'] > 0)
                                <span class="delta-new">🆕 Baru</span>
                            @elseif($pctRow > 0)
                                <span class="delta-up">▲ {{ abs($pctRow) }}%</span>
                            @elseif($pctRow < 0)
                                <span class="delta-down">▼ {{ abs($pctRow) }}%</span>
                            @elseif($row['cur'] == 0 && $row['prev'] == 0)
                                <span class="delta-same">—</span>
                            @else
                                <span class="delta-same">→ 0%</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                @php
                    $totalCur  = array_sum(array_column($perubahanBulanan, 'cur'));
                    $totalPrev = array_sum(array_column($perubahanBulanan, 'prev'));
                    $totalSel  = $totalCur - $totalPrev;
                    $totalPctY = $totalPrev > 0 ? round(($totalSel / $totalPrev) * 100, 1) : null;
                @endphp
                <tfoot>
                    <tr style="font-weight:700;border-top:2px solid rgba(255,255,255,.15);">
                        <td>Total</td>
                        <td style="color:var(--muted);">Rp {{ number_format($totalPrev, 0, ',', '.') }}</td>
                        <td class="amount-positive">Rp {{ number_format($totalCur, 0, ',', '.') }}</td>
                        <td class="{{ $totalSel >= 0 ? 'amount-positive' : 'amount-negative' }}">
                            {{ $totalSel >= 0 ? '+' : '' }}Rp {{ number_format($totalSel, 0, ',', '.') }}
                        </td>
                        <td>
                            @if($totalPctY !== null)
                                <span class="{{ $totalPctY >= 0 ? 'delta-up' : 'delta-down' }}">
                                    {{ $totalPctY >= 0 ? '▲' : '▼' }} {{ abs($totalPctY) }}%
                                </span>
                            @else
                                <span class="delta-new">🆕</span>
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Grafik Batang Tahun Dipilih --}}
    <div class="card" style="margin-bottom:24px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:20px;">📈 Grafik Tabungan Bulanan {{ $tahunDipilih }}</div>
        <div class="chart-bar-wrap">
            <canvas id="barChart"></canvas>
        </div>
    </div>

    {{-- Grid: Rincian Bulanan + Saldo Per Bank --}}
    <div class="grid-2">
        {{-- Rincian Bulanan --}}
        <div class="card">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">📅 Rincian Per Bulan {{ $tahunDipilih }}</div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Status</th>
                            <th>Total Masuk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 1; $i <= 12; $i++)
                        <tr>
                            <td style="font-weight:500;">{{ $namaBulan[$i-1] }} {{ $tahunDipilih }}</td>
                            <td>
                                @if($monthlyData[$i] > 0)
                                    <span class="month-status-ok">✅ Aktif</span>
                                @else
                                    <span class="month-status-nil">— Kosong</span>
                                @endif
                            </td>
                            <td class="{{ $monthlyData[$i] > 0 ? 'amount-positive' : '' }}">
                                Rp {{ number_format($monthlyData[$i], 0, ',', '.') }}
                            </td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Saldo Per Bank --}}
        <div class="card">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">🏦 Saldo Per Alokasi ({{ $tahunDipilih }})</div>
            @if($perBank->count() > 0)
                @foreach($perBank as $b)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid rgba(38,51,73,.5);">
                    <span style="font-weight:500;">🏦 {{ $b->alokasi_bank }}</span>
                    <span style="color:var(--green);font-weight:700;">Rp {{ number_format($b->saldo, 0, ',', '.') }}</span>
                </div>
                @endforeach
            @else
                <p style="color:var(--muted);font-size:13px;">Belum ada saldo tercatat untuk tahun ini.</p>
            @endif

            {{-- Semua Transaksi --}}
            <div style="font-size:15px;font-weight:700;margin:24px 0 14px;">📋 Semua Transaksi {{ $tahunDipilih }}</div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Bank</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semuaTransaksi as $t)
                        <tr>
                            <td style="color:var(--muted);white-space:nowrap;">{{ $t->tanggal->format('d M Y') }}</td>
                            <td style="font-weight:500;max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $t->nama }}</td>
                            <td><span class="badge {{ $t->kategori==='Penarikan' ? 'badge-red' : 'badge-blue' }}">{{ $t->kategori }}</span></td>
                            <td style="color:var(--muted);">{{ $t->alokasi_bank }}</td>
                            <td class="{{ $t->jumlah < 0 ? 'amount-negative' : 'amount-positive' }}" style="white-space:nowrap;">
                                {{ $t->jumlah < 0 ? '-' : '+' }}Rp {{ number_format(abs($t->jumlah), 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:24px;">Belum ada transaksi di tahun {{ $tahunDipilih }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// ── Grafik YoY (grouped bar) ─────────────────────────
const yoyCtx = document.getElementById('yoyChart').getContext('2d');
const labels  = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
const dataCur  = {!! json_encode(array_values($monthlyData)) !!};
const dataPrev = {!! json_encode(array_values($monthlyBanding)) !!};
const tahunCur  = {{ $tahunDipilih }};
const tahunPrev = {{ $tahunBanding }};

new Chart(yoyCtx, {
    type: 'bar',
    data: {
        labels,
        datasets: [
            {
                label: String(tahunPrev),
                data: dataPrev,
                backgroundColor: 'rgba(148,163,184,0.45)',
                borderRadius: 6, borderWidth: 0, maxBarThickness: 30,
            },
            {
                label: String(tahunCur),
                data: dataCur,
                backgroundColor: ctx => ctx.raw > 0 ? 'rgba(59,158,255,0.85)' : 'rgba(239,68,68,0.5)',
                borderRadius: 6, borderWidth: 0, maxBarThickness: 30,
            },
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { labels: { color: '#8899b4', font: { family: 'Poppins', size: 12 } } },
            tooltip: {
                callbacks: {
                    label: ctx => ' Rp ' + ctx.raw.toLocaleString('id-ID')
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(38,51,73,0.6)' },
                ticks: { color: '#8899b4', font: { family: 'Poppins' },
                    callback: v => 'Rp' + (v >= 1e6 ? (v/1e6).toFixed(0)+'jt' : (v >= 1e3 ? (v/1e3).toFixed(0)+'rb' : v))
                }
            },
            x: { grid: { display: false }, ticks: { color: '#8899b4', font: { family: 'Poppins' } } }
        }
    }
});

// ── Grafik bulanan tahun dipilih ──────────────────────
const ctx = document.getElementById('barChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Total (Rp)',
            data: dataCur,
            backgroundColor: ctx => ctx.raw > 0 ? 'rgba(59,158,255,0.8)' : 'rgba(38,51,73,0.5)',
            borderRadius: 8, borderWidth: 0, maxBarThickness: 45,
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
                    callback: v => 'Rp' + (v >= 1e6 ? (v/1e6).toFixed(0)+'jt' : (v >= 1e3 ? (v/1e3).toFixed(0)+'rb' : v))
                }
            },
            x: { grid: { display: false }, ticks: { color: '#8899b4', font: { family: 'Poppins' } } }
        }
    }
});
</script>
@endsection

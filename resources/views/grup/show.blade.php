@extends('layouts.app')
@section('title', $grup->nama_grup)

@section('extra-styles')
<style>
.member-row {
    display:flex; align-items:center; gap:14px;
    padding:14px 0; border-bottom:1px solid rgba(38,51,73,.5);
}
.member-row:last-child { border-bottom:none; }
.member-avatar {
    width:42px; height:42px; border-radius:12px; flex-shrink:0;
    background:linear-gradient(135deg, var(--accent), var(--purple));
    display:flex; align-items:center; justify-content:center;
    font-size:16px; font-weight:700; color:#fff;
}
.setoran-row { padding:12px 0; border-bottom:1px solid rgba(38,51,73,.4); }
.setoran-row:last-child { border-bottom:none; }
.donut-wrap { position:relative; max-width:200px; margin:0 auto 16px; }
.donut-center { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); text-align:center; pointer-events:none; }
</style>
@endsection

@section('content')
<div class="container">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <h1>{{ $grup->nama_grup }}</h1>
                @php $sc = match($grup->status) { 'selesai' => 'badge-green', 'ditutup' => 'badge-yellow', default => 'badge-blue' }; @endphp
                <span class="badge {{ $sc }}">{{ ucfirst($grup->status) }}</span>
            </div>
            @if($grup->deskripsi)
                <p>{{ $grup->deskripsi }}</p>
            @endif
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            @if($grup->dibuat_oleh === $username)
                <a href="{{ route('grup.edit', $grup->id) }}" class="btn btn-ghost btn-sm">⚙️ Edit</a>
            @else
                <form action="{{ route('grup.keluar', $grup->id) }}" method="POST"
                      onsubmit="return confirm('Yakin keluar dari grup ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-ghost btn-sm" style="color:var(--red);">🚪 Keluar</button>
                </form>
            @endif
            <a href="{{ route('grup.index') }}" class="btn btn-ghost btn-sm">⬅ Kembali</a>
        </div>
    </div>

    {{-- Kode Grup --}}
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;flex-wrap:wrap;">
        <span style="font-size:13px;color:var(--muted);">Kode Grup:</span>
        <span class="grup-kode" onclick="copyKode('{{ $grup->kode_grup }}')"
              style="display:inline-flex;align-items:center;gap:6px;background:rgba(59,158,255,.1);border:1px solid rgba(59,158,255,.2);color:var(--accent);border-radius:8px;padding:6px 14px;font-size:15px;font-weight:700;letter-spacing:3px;cursor:pointer;">
            📋 {{ $grup->kode_grup }}
        </span>
        <span style="font-size:12px;color:var(--muted);">← Bagikan ke teman untuk join</span>
    </div>

    {{-- Stats row --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:24px;">
        <div class="card card-sm" style="border-left:3px solid var(--green);">
            <div class="stat-label">Terkumpul</div>
            <div class="stat-value" style="color:var(--green);font-size:20px;">Rp {{ number_format($totalTerkumpul, 0, ',', '.') }}</div>
        </div>
        <div class="card card-sm" style="border-left:3px solid var(--accent);">
            <div class="stat-label">Target</div>
            <div class="stat-value" style="font-size:20px;">Rp {{ number_format($grup->target_nominal, 0, ',', '.') }}</div>
        </div>
        <div class="card card-sm" style="border-left:3px solid var(--yellow);">
            <div class="stat-label">Sisa</div>
            <div class="stat-value" style="color:var(--yellow);font-size:20px;">
                Rp {{ number_format(max(0, $grup->target_nominal - $totalTerkumpul), 0, ',', '.') }}
            </div>
        </div>
        <div class="card card-sm" style="border-left:3px solid var(--purple);">
            <div class="stat-label">Anggota</div>
            <div class="stat-value" style="font-size:20px;">{{ $grup->anggota->count() }} orang</div>
        </div>
    </div>

    {{-- Progress bar besar --}}
    <div class="card" style="margin-bottom:24px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
            <span style="font-size:14px;font-weight:600;">📈 Progress Keseluruhan</span>
            <span style="font-size:20px;font-weight:800;color:{{ $persen >= 100 ? 'var(--green)' : 'var(--accent)' }};">{{ $persen }}%</span>
        </div>
        <div class="progress-wrap" style="height:14px;">
            <div class="progress-fill" style="width:{{ $persen }}%;background:{{ $persen >= 100 ? 'linear-gradient(90deg,var(--green),#34d399)' : 'linear-gradient(90deg,var(--accent),var(--purple))' }};"></div>
        </div>
        @if($grup->tanggal_target)
            <div style="font-size:12px;color:var(--muted);margin-top:8px;">
                ⏰ Deadline: {{ $grup->tanggal_target->format('d M Y') }}
                ({{ now()->diffInDays($grup->tanggal_target, false) > 0 ? now()->diffInDays($grup->tanggal_target).' hari lagi' : 'Sudah lewat' }})
            </div>
        @endif
    </div>

    <div class="grid-2">
        {{-- Kolom Kiri: Form Setor + Anggota --}}
        <div>
            {{-- Form Setor --}}
            @if($grup->status === 'aktif' && $saya)
            <div class="card" style="margin-bottom:20px;">
                <div style="font-size:15px;font-weight:700;margin-bottom:18px;color:var(--green);">💰 Catat Setoran</div>
                <form action="{{ route('grup.setor', $grup->id) }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>👤 Atas Nama</label>
                        <select class="form-control" name="anggota_id" required>
                            <option value="">— Pilih Anggota —</option>
                            @foreach($grup->anggota as $a)
                                <option value="{{ $a->id }}" {{ $a->id === $saya->id ? 'selected' : '' }}>
                                    {{ $a->nama_tampilan }}
                                    @if($a->peran === 'ketua') 👑 @endif
                                </option>
                            @endforeach
                        </select>
                        @error('anggota_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label>💵 Jumlah (Rp)</label>
                        <input class="form-control {{ $errors->has('jumlah') ? 'is-invalid' : '' }}"
                            type="number" name="jumlah" value="{{ old('jumlah') }}"
                            placeholder="0" min="100" step="100" required>
                        @error('jumlah')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label>📅 Tanggal</label>
                        <input class="form-control" type="date" name="tanggal"
                            value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        @error('tanggal')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label>📝 Keterangan (opsional)</label>
                        <input class="form-control" type="text" name="keterangan"
                            value="{{ old('keterangan') }}"
                            placeholder="Cth: Transfer BCA, Setor tunai...">
                    </div>

                    <button type="submit" class="btn btn-green btn-full">💾 Simpan Setoran</button>
                </form>
            </div>
            @endif

            {{-- Daftar Anggota & Kontribusi --}}
            <div class="card">
                <div style="font-size:15px;font-weight:700;margin-bottom:16px;">👥 Kontribusi Anggota</div>

                {{-- Donut chart kontribusi --}}
                <div class="donut-wrap">
                    <canvas id="donutKontribusi"></canvas>
                    <div class="donut-center">
                        <div style="font-size:11px;color:var(--muted);">Total</div>
                        <div style="font-size:13px;font-weight:700;">Rp {{ number_format($totalTerkumpul/1e6, 1) }}jt</div>
                    </div>
                </div>

                @foreach($setoranPerAnggota as $item)
                @php $a = $item['anggota']; @endphp
                <div class="member-row">
                    <div class="member-avatar">{{ strtoupper(substr($a->nama_tampilan, 0, 1)) }}</div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:13.5px;font-weight:600;">
                            {{ $a->nama_tampilan }}
                            @if($a->peran === 'ketua') <span style="font-size:11px;">👑</span> @endif
                        </div>
                        <div class="progress-wrap" style="height:5px;margin-top:6px;">
                            <div class="progress-fill" style="width:{{ $item['persen'] }}%;"></div>
                        </div>
                    </div>
                    <div style="text-align:right;flex-shrink:0;">
                        <div style="font-size:13px;font-weight:700;color:var(--green);">
                            Rp {{ number_format($item['total'], 0, ',', '.') }}
                        </div>
                        <div style="font-size:11px;color:var(--muted);">{{ $item['persen'] }}%</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Kolom Kanan: Riwayat Setoran --}}
        <div class="card">
            <div style="font-size:15px;font-weight:700;margin-bottom:16px;">📋 Riwayat Setoran</div>

            @if($grup->setoran->isEmpty())
                <div style="text-align:center;padding:40px;color:var(--muted);font-size:13px;">
                    Belum ada setoran. Jadilah yang pertama! 💪
                </div>
            @else
                <div style="max-height:600px;overflow-y:auto;">
                    @foreach($grup->setoran as $s)
                    <div class="setoran-row">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;">
                            <div>
                                <div style="font-size:13.5px;font-weight:600;">{{ $s->nama_anggota }}</div>
                                <div style="font-size:11px;color:var(--muted);margin-top:2px;">
                                    {{ $s->tanggal->format('d M Y') }}
                                    @if($s->keterangan) · {{ $s->keterangan }} @endif
                                </div>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                                <span style="font-size:14px;font-weight:700;color:var(--green);">
                                    +Rp {{ number_format($s->jumlah, 0, ',', '.') }}
                                </span>
                                @if($saya && ($saya->peran === 'ketua' || $s->anggota_id === $saya->id))
                                <form action="{{ route('grup.setor.hapus', [$grup->id, $s->id]) }}" method="POST"
                                      onsubmit="return confirm('Hapus setoran ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background:none;border:none;color:var(--muted);cursor:pointer;font-size:14px;padding:2px 4px;" title="Hapus">🗑</button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Donut kontribusi anggota
const kontribusiData = @json($setoranPerAnggota->map(fn($x) => ['nama' => $x['anggota']->nama_tampilan, 'total' => $x['total']]));
const pieColors = ['#3b9eff','#22d3a4','#f7c948','#a78bfa','#f96060','#34d399','#fb923c','#60a5fa','#e879f9','#4ade80'];

if (kontribusiData.length > 0 && kontribusiData.some(x => x.total > 0)) {
    new Chart(document.getElementById('donutKontribusi'), {
        type: 'doughnut',
        data: {
            labels: kontribusiData.map(x => x.nama),
            datasets: [{
                data: kontribusiData.map(x => x.total),
                backgroundColor: pieColors.slice(0, kontribusiData.length),
                borderColor: '#111827', borderWidth: 2, hoverOffset: 6,
            }]
        },
        options: {
            responsive: true, cutout: '65%',
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' Rp ' + ctx.raw.toLocaleString('id-ID') } }
            }
        }
    });
} else {
    document.getElementById('donutKontribusi').closest('.donut-wrap').innerHTML =
        '<p style="text-align:center;color:#8899b4;font-size:12px;padding:20px 0;">Belum ada data</p>';
}

function copyKode(kode) {
    navigator.clipboard.writeText(kode).then(() => {
        const t = document.createElement('div');
        t.className = 'toast toast-success';
        t.textContent = '✅ Kode ' + kode + ' disalin!';
        document.querySelector('.toast-wrap').appendChild(t);
        setTimeout(() => t.remove(), 3000);
    });
}
</script>
@endsection
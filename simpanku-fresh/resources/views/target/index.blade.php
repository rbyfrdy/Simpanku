@extends('layouts.app')
@section('title', 'Target Impian')

@section('extra-styles')
<style>
.target-item {
    background:var(--bg2); border:1px solid var(--border); border-radius:14px;
    padding:18px 20px; margin-bottom:14px;
    transition:.2s;
}
.target-item:hover { border-color:var(--accent); transform:translateY(-1px); }
.target-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px; }
.target-name { font-size:15px; font-weight:700; }
.target-meta { font-size:12px; color:var(--muted); margin-top:3px; }
.target-actions { display:flex; gap:8px; }
.progress-labels { display:flex; justify-content:space-between; font-size:12px; color:var(--muted); margin-top:7px; }
</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>🎯 Target Impian</h1>
            <p>Tetapkan target dan pantau progressmu!</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm">⬅ Dashboard</a>
    </div>

    <div class="grid-2">
        {{-- Form Tambah --}}
        <div class="card">
            <div style="font-size:16px;font-weight:700;margin-bottom:20px;color:var(--yellow);">✨ Tambah Target Baru</div>
            <form action="{{ route('target.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>🏆 Nama Impian</label>
                    <input class="form-control {{ $errors->has('target_nama') ? 'is-invalid' : '' }}"
                        type="text" name="target_nama" value="{{ old('target_nama') }}"
                        placeholder="Cth: Beli PS5, Liburan Bali, Laptop baru..." required>
                    @error('target_nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>💰 Dana yang Dibutuhkan (Rp)</label>
                    <input class="form-control {{ $errors->has('target_jumlah') ? 'is-invalid' : '' }}"
                        type="number" name="target_jumlah" value="{{ old('target_jumlah') }}"
                        placeholder="0" min="1" required>
                    @error('target_jumlah')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>⏳ Jangka Waktu (Bulan)</label>
                    <input class="form-control {{ $errors->has('jangka_waktu') ? 'is-invalid' : '' }}"
                        type="number" name="jangka_waktu" value="{{ old('jangka_waktu') }}"
                        placeholder="12" min="1" required>
                    @error('jangka_waktu')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>📝 Keterangan (Opsional)</label>
                    <textarea class="form-control" name="keterangan" rows="2" placeholder="Catatan singkat untuk impian ini...">{{ old('keterangan') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-full" style="padding:13px;">
                    🎯 Simpan Target
                </button>
            </form>
        </div>

        {{-- Daftar Target --}}
        <div class="card">
            <div style="font-size:16px;font-weight:700;margin-bottom:20px;">📋 Impian Aktif
                <span class="badge badge-blue" style="margin-left:8px;">{{ $targets->count() }}</span>
            </div>

            @if($targets->count() === 0)
                <div style="text-align:center;padding:40px 20px;">
                    <div style="font-size:48px;margin-bottom:12px;">🌟</div>
                    <p style="color:var(--muted);font-size:13px;">Belum ada target. Yuk buat impianmu sekarang!</p>
                </div>
            @else
                @foreach($targets as $t)
                <div class="target-item">
                    <div class="target-header">
                        <div>
                            <div class="target-name">{{ $t->nama_target }}</div>
                            <div class="target-meta">
                                Rp {{ number_format($t->jumlah_target, 0, ',', '.') }}
                                @if($t->jangka_waktu) • ⏱ {{ $t->jangka_waktu }} bulan @endif
                            </div>
                        </div>
                        <div class="target-actions">
                            <a href="{{ route('target.edit', $t->id) }}" class="btn btn-ghost btn-sm">✏️</a>
                            <form action="{{ route('target.destroy', $t->id) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red);"
                                    onclick="return confirm('Hapus target ini?')">🗑️</button>
                            </form>
                        </div>
                    </div>
                    <div class="progress-wrap">
                        <div class="progress-fill" style="width:{{ $t->persen_val }}%;"></div>
                    </div>
                    <div class="progress-labels">
                        <span style="color:var(--green);">Rp {{ number_format($t->terkumpul_val, 0, ',', '.') }}</span>
                        <span style="color:var(--accent);font-weight:600;">{{ round($t->persen_val, 1) }}%</span>
                        <span>Rp {{ number_format($t->jumlah_target, 0, ',', '.') }}</span>
                    </div>
                    @if($t->terkumpul_val >= $t->jumlah_target)
                        <div style="font-size:12px;color:var(--green);margin-top:6px;font-weight:600;">✅ Target Tercapai!</div>
                    @elseif($t->keterangan)
                        <div style="font-size:11.5px;color:var(--muted);margin-top:6px;">📝 {{ $t->keterangan }}</div>
                    @endif
                </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection

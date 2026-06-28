@extends('layouts.app')
@section('title', 'Buat Grup Tabungan')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>➕ Buat Grup Tabungan</h1>
            <p>Mulai menabung bersama teman atau keluarga</p>
        </div>
        <a href="{{ route('grup.index') }}" class="btn btn-ghost btn-sm">⬅ Kembali</a>
    </div>

    <div style="max-width:600px;margin:0 auto;">
        <div class="card">
            <form action="{{ route('grup.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>🏷️ Nama Grup</label>
                    <input class="form-control {{ $errors->has('nama_grup') ? 'is-invalid' : '' }}"
                        type="text" name="nama_grup" value="{{ old('nama_grup') }}"
                        placeholder="Cth: Liburan Bali 2025, Arisan Keluarga, Patungan Motor..."
                        required>
                    @error('nama_grup')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>📝 Deskripsi (opsional)</label>
                    <textarea class="form-control" name="deskripsi" rows="2"
                        placeholder="Ceritakan tujuan grup ini...">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-group">
                    <label>🎯 Target Nominal (Rp)</label>
                    <input class="form-control {{ $errors->has('target_nominal') ? 'is-invalid' : '' }}"
                        type="number" name="target_nominal" value="{{ old('target_nominal') }}"
                        placeholder="0" min="1000" step="1000" required>
                    <span style="font-size:11px;color:var(--muted);margin-top:4px;display:block;">
                        Total yang ingin dikumpulkan bersama
                    </span>
                    @error('target_nominal')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>📅 Deadline Target (opsional)</label>
                    <input class="form-control {{ $errors->has('tanggal_target') ? 'is-invalid' : '' }}"
                        type="date" name="tanggal_target" value="{{ old('tanggal_target') }}"
                        min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    @error('tanggal_target')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>👤 Nama Kamu di Grup</label>
                    <input class="form-control {{ $errors->has('nama_tampilan') ? 'is-invalid' : '' }}"
                        type="text" name="nama_tampilan" value="{{ old('nama_tampilan') }}"
                        placeholder="Nama yang ditampilkan ke anggota lain"
                        required>
                    <span style="font-size:11px;color:var(--muted);margin-top:4px;display:block;">
                        Bisa nama asli, panggilan, atau alias
                    </span>
                    @error('nama_tampilan')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px;">
                    🚀 Buat Grup & Dapatkan Kode
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
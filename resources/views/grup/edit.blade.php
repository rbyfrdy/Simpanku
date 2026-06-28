@extends('layouts.app')
@section('title', 'Edit Grup')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>⚙️ Edit Grup</h1>
            <p>{{ $grup->nama_grup }}</p>
        </div>
        <a href="{{ route('grup.show', $grup->id) }}" class="btn btn-ghost btn-sm">⬅ Kembali</a>
    </div>

    <div style="max-width:600px;margin:0 auto;">
        <div class="card">
            <form action="{{ route('grup.update', $grup->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="form-group">
                    <label>🏷️ Nama Grup</label>
                    <input class="form-control {{ $errors->has('nama_grup') ? 'is-invalid' : '' }}"
                        type="text" name="nama_grup" value="{{ old('nama_grup', $grup->nama_grup) }}" required>
                    @error('nama_grup')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>📝 Deskripsi</label>
                    <textarea class="form-control" name="deskripsi" rows="2">{{ old('deskripsi', $grup->deskripsi) }}</textarea>
                </div>

                <div class="form-group">
                    <label>🎯 Target Nominal (Rp)</label>
                    <input class="form-control {{ $errors->has('target_nominal') ? 'is-invalid' : '' }}"
                        type="number" name="target_nominal"
                        value="{{ old('target_nominal', $grup->target_nominal) }}"
                        min="1000" step="1000" required>
                    @error('target_nominal')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>📅 Deadline Target</label>
                    <input class="form-control" type="date" name="tanggal_target"
                        value="{{ old('tanggal_target', $grup->tanggal_target?->format('Y-m-d')) }}">
                </div>

                <div class="form-group">
                    <label>🔄 Status Grup</label>
                    <select class="form-control" name="status">
                        <option value="aktif"   {{ $grup->status === 'aktif'   ? 'selected' : '' }}>🟢 Aktif</option>
                        <option value="selesai" {{ $grup->status === 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                        <option value="ditutup" {{ $grup->status === 'ditutup' ? 'selected' : '' }}>🔒 Ditutup</option>
                    </select>
                </div>

                <div style="background:rgba(59,158,255,.07);border-radius:10px;padding:14px;margin-bottom:18px;font-size:12px;color:var(--muted);">
                    <strong style="color:var(--accent);">ℹ️ Info:</strong>
                    Kode grup <strong style="color:var(--text);">{{ $grup->kode_grup }}</strong> tidak bisa diubah.
                    Bagikan ke anggota baru untuk join.
                </div>

                <button type="submit" class="btn btn-primary btn-full">💾 Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
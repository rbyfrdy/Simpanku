@extends('layouts.app')
@section('title', 'Edit Transaksi')

@section('extra-styles')
<style>.form-wrap { max-width:520px; margin:0 auto; }</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>✏️ Edit Transaksi</h1>
            <p>Perbarui detail transaksi tabunganmu.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm">⬅ Kembali</a>
    </div>

    <div class="form-wrap">
        <div class="card">
            <form action="{{ route('tabungan.update', $tabungan->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="form-group">
                    <label>📝 Nama Transaksi</label>
                    <input class="form-control" type="text" name="nama" value="{{ old('nama', $tabungan->nama) }}" required>
                </div>

                <div class="form-group">
                    <label>💵 Jumlah (Rp)</label>
                    <input class="form-control" type="number" name="jumlah" value="{{ old('jumlah', $tabungan->jumlah) }}" required>
                    <small style="color:var(--muted);font-size:11px;">Gunakan angka negatif untuk penarikan.</small>
                </div>

                <div class="form-group">
                    <label>📂 Kategori</label>
                    <select class="form-control" name="kategori">
                        @foreach(['Gaji','Tabungan','Bonus','Lainnya','Penarikan'] as $k)
                            <option value="{{ $k }}" {{ (old('kategori', $tabungan->kategori) == $k) ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>🎯 Target</label>
                    <select class="form-control" name="id_target">
                        <option value="0" {{ !$tabungan->id_target ? 'selected' : '' }}>🏦 Tabungan Umum</option>
                        @foreach($targets as $t)
                            <option value="{{ $t->id }}" {{ (old('id_target', $tabungan->id_target) == $t->id) ? 'selected' : '' }}>
                                🎯 {{ $t->nama_target }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>🏦 Alokasi Bank</label>
                    <select class="form-control" name="alokasi_bank">
                        @foreach(['Cash','BCA','Mandiri','BRI','BNI','BSI','E-Wallet','Lainnya'] as $bank)
                            <option value="{{ $bank }}" {{ (old('alokasi_bank', $tabungan->alokasi_bank) == $bank) ? 'selected' : '' }}>{{ $bank }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>📅 Tanggal</label>
                    <input class="form-control" type="date" name="tanggal" value="{{ old('tanggal', $tabungan->tanggal->toDateString()) }}" required>
                </div>

                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;padding:13px;">💾 Simpan Perubahan</button>
                </div>
            </form>

            {{-- Hapus --}}
            <form action="{{ route('tabungan.destroy', $tabungan->id) }}" method="POST" style="margin-top:12px;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-red btn-full" style="padding:12px;"
                    onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                    🗑️ Hapus Transaksi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

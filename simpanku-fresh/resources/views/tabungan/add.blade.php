@extends('layouts.app')
@section('title', 'Catat Tabungan')

@section('extra-styles')
<style>
.form-wrap { max-width:520px; margin:0 auto; }
.rp-input-wrap { position:relative; }
.rp-prefix { position:absolute; left:15px; top:50%; transform:translateY(-50%); color:var(--green); font-weight:700; font-size:14px; }
.rp-input { padding-left:40px !important; }
</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>💰 Catat Tabungan</h1>
            <p>Setiap nominal kecil berharga untuk masa depan.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm">⬅ Kembali</a>
    </div>

    <div class="form-wrap">
        <div class="card">
            <form action="{{ route('tabungan.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>📝 Nama Transaksi</label>
                    <input class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                        type="text" name="nama" value="{{ old('nama') }}"
                        placeholder="Cth: Sisa uang jajan, Gaji bulan ini...">
                    @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>💵 Jumlah (Rp)</label>
                    <div class="rp-input-wrap">
                        <span class="rp-prefix">Rp</span>
                        <input class="form-control rp-input {{ $errors->has('jumlah') ? 'is-invalid' : '' }}"
                            type="number" name="jumlah" value="{{ old('jumlah') }}"
                            placeholder="0" min="1">
                    </div>
                    @error('jumlah')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>📂 Kategori</label>
                    <select class="form-control {{ $errors->has('kategori') ? 'is-invalid' : '' }}" name="kategori">
                        <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>Pilih kategori dana</option>
                        <option value="Gaji"     {{ old('kategori')=='Gaji'     ? 'selected' : '' }}>💼 Gaji Pokok</option>
                        <option value="Tabungan" {{ old('kategori')=='Tabungan' ? 'selected' : '' }}>🏦 Sisa Uang / Tabungan</option>
                        <option value="Bonus"    {{ old('kategori')=='Bonus'    ? 'selected' : '' }}>🎁 Bonus / Hadiah</option>
                        <option value="Lainnya"  {{ old('kategori')=='Lainnya'  ? 'selected' : '' }}>📌 Sumber Lainnya</option>
                    </select>
                    @error('kategori')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>🎯 Masukkan ke Target</label>
                    <select class="form-control" name="id_target">
                        <option value="0">🏦 Tabungan Umum (tidak ke target khusus)</option>
                        @foreach($targets as $t)
                            <option value="{{ $t->id }}" {{ old('id_target') == $t->id ? 'selected' : '' }}>
                                🎯 {{ $t->nama_target }} (Rp {{ number_format($t->jumlah_target, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>🏦 Simpan Di Mana?</label>
                    <select class="form-control {{ $errors->has('alokasi_bank') ? 'is-invalid' : '' }}" name="alokasi_bank">
                        <option value="" disabled {{ old('alokasi_bank') ? '' : 'selected' }}>Pilih tempat penyimpanan</option>
                        <option value="Cash"     {{ old('alokasi_bank')=='Cash'     ? 'selected' : '' }}>💵 Uang Tunai (Cash)</option>
                        <option value="BCA"      {{ old('alokasi_bank')=='BCA'      ? 'selected' : '' }}>🏦 Bank BCA</option>
                        <option value="Mandiri"  {{ old('alokasi_bank')=='Mandiri'  ? 'selected' : '' }}>🏦 Bank Mandiri</option>
                        <option value="BRI"      {{ old('alokasi_bank')=='BRI'      ? 'selected' : '' }}>🏦 Bank BRI</option>
                        <option value="BNI"      {{ old('alokasi_bank')=='BNI'      ? 'selected' : '' }}>🏦 Bank BNI</option>
                        <option value="BSI"      {{ old('alokasi_bank')=='BSI'      ? 'selected' : '' }}>🌙 Bank BSI</option>
                        <option value="E-Wallet" {{ old('alokasi_bank')=='E-Wallet' ? 'selected' : '' }}>📱 E-Wallet (Dana/Ovo/Gopay)</option>
                        <option value="Lainnya"  {{ old('alokasi_bank')=='Lainnya'  ? 'selected' : '' }}>📌 Lainnya</option>
                    </select>
                    @error('alokasi_bank')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>📅 Tanggal</label>
                    <input class="form-control {{ $errors->has('tanggal') ? 'is-invalid' : '' }}"
                        type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}">
                    @error('tanggal')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn btn-green btn-full" style="margin-top:8px;padding:14px;">
                    💾 Simpan Tabungan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

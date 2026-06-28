@extends('layouts.app')
@section('title', 'Join Grup Tabungan')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>🔑 Join Grup Tabungan</h1>
            <p>Masukkan kode 8 karakter dari ketua grup</p>
        </div>
        <a href="{{ route('grup.index') }}" class="btn btn-ghost btn-sm">⬅ Kembali</a>
    </div>

    <div style="max-width:500px;margin:0 auto;">

        {{-- Alert nama mirip --}}
        @if(session('nama_mirip'))
        <div class="card" style="margin-bottom:20px;border-color:var(--yellow);">
            <div style="font-size:14px;font-weight:700;color:var(--yellow);margin-bottom:10px;">
                ⚠️ Nama Serupa Ditemukan
            </div>
            <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">
                Ada anggota bernama <strong style="color:var(--text);">"{{ session('nama_mirip') }}"</strong> di grup ini.
                Apakah kamu orang yang sama? Pilih salah satu:
            </p>
            {{-- Pakai nama yang sudah ada --}}
            <form action="{{ route('grup.join.pakai') }}" method="POST" style="margin-bottom:10px;">
                @csrf
                @php
                    $grupTemp = \App\Models\GrupTabungan::where('kode_grup', session('kode_input'))->first();
                @endphp
                <input type="hidden" name="grup_id" value="{{ $grupTemp?->id }}">
                <input type="hidden" name="nama_tampilan" value="{{ session('nama_mirip') }}">
                <button type="submit" class="btn btn-yellow btn-full" style="background:rgba(247,201,72,.15);color:var(--yellow);border:1px solid rgba(247,201,72,.3);">
                    ✅ Ya, saya adalah "{{ session('nama_mirip') }}"
                </button>
            </form>
            {{-- Lanjut pakai nama baru --}}
            <form action="{{ route('grup.join.post') }}" method="POST">
                @csrf
                <input type="hidden" name="kode_grup" value="{{ session('kode_input') }}">
                <input type="hidden" name="nama_tampilan" value="{{ session('nama_input') }}">
                <input type="hidden" name="force" value="1">
                <button type="submit" class="btn btn-ghost btn-full">
                    ➕ Tidak, buat nama baru "{{ session('nama_input') }}"
                </button>
            </form>
        </div>
        @endif

        <div class="card">
            <form action="{{ route('grup.join.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>🔑 Kode Grup</label>
                    <input class="form-control {{ $errors->has('kode_grup') ? 'is-invalid' : '' }}"
                        type="text" name="kode_grup"
                        value="{{ old('kode_grup', session('kode_input')) }}"
                        placeholder="Contoh: AB3K9MXZ"
                        maxlength="8"
                        style="text-transform:uppercase;letter-spacing:3px;font-size:18px;font-weight:700;text-align:center;"
                        oninput="this.value=this.value.toUpperCase()"
                        required>
                    @error('kode_grup')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>👤 Nama Kamu di Grup</label>
                    <input class="form-control {{ $errors->has('nama_tampilan') ? 'is-invalid' : '' }}"
                        type="text" name="nama_tampilan"
                        value="{{ old('nama_tampilan') }}"
                        placeholder="Nama yang ditampilkan ke anggota lain"
                        required>
                    <span style="font-size:11px;color:var(--muted);margin-top:4px;display:block;">
                        Nama ini akan dipakai untuk mencatat setoranmu
                    </span>
                    @error('nama_tampilan')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    🤝 Join Grup
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
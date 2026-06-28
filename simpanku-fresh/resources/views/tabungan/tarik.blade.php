@extends('layouts.app')
@section('title', 'Tarik Dana')

@section('extra-styles')
<style>
.form-wrap { max-width:480px; margin:0 auto; }
.bank-saldo { font-size:11px; color:var(--green); margin-left:6px; }
</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>💸 Tarik Dana</h1>
            <p>Ambil uang dari alokasi tabunganmu.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm">⬅ Kembali</a>
    </div>

    <div class="form-wrap">
        <div class="card">

            @if($banks->count() === 0)
                <div style="text-align:center; padding:40px 20px;">
                    <div style="font-size:48px;margin-bottom:14px;">🏦</div>
                    <p style="color:var(--muted);font-size:14px;margin-bottom:20px;">
                        Kamu belum punya saldo di bank manapun untuk ditarik.
                    </p>
                    <a href="{{ route('tabungan.add') }}" class="btn btn-green">+ Catat Tabungan Dulu</a>
                </div>
            @else
                <form action="{{ route('tabungan.tarik.post') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>🏦 Ambil dari Mana?</label>
                        <select class="form-control {{ $errors->has('alokasi_bank') ? 'is-invalid' : '' }}" name="alokasi_bank" required>
                            <option value="" disabled selected>Pilih sumber dana</option>
                            @foreach($banks as $b)
                                <option value="{{ $b->alokasi_bank }}" {{ old('alokasi_bank') == $b->alokasi_bank ? 'selected' : '' }}>
                                    {{ $b->alokasi_bank }} — Saldo: Rp {{ number_format($b->saldo, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('alokasi_bank')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label>📝 Keterangan Penarikan</label>
                        <input class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                            type="text" name="nama" value="{{ old('nama') }}"
                            placeholder="Cth: Beli bensin, Bayar tagihan..." required>
                        @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label>💵 Jumlah Tarik (Rp)</label>
                        <input class="form-control {{ $errors->has('jumlah') ? 'is-invalid' : '' }}"
                            type="number" name="jumlah" value="{{ old('jumlah') }}"
                            placeholder="0" min="1" required>
                        @error('jumlah')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div style="background:rgba(249,96,96,.07);border:1px solid rgba(249,96,96,.2);border-radius:11px;padding:14px;margin-bottom:20px;">
                        <p style="font-size:12.5px;color:var(--red);">⚠️ Dana yang ditarik akan mengurangi saldo di alokasi yang dipilih. Pastikan jumlah tidak melebihi saldo yang tersedia.</p>
                    </div>

                    <button type="submit" class="btn btn-red btn-full" style="padding:14px;"
                        onclick="return confirm('Yakin ingin menarik dana?')">
                        💸 Tarik Dana Sekarang
                    </button>
                </form>
            @endif
        </div>

        {{-- Ringkasan saldo per bank --}}
        @if($banks->count() > 0)
        <div class="card" style="margin-top:16px;">
            <div style="font-size:14px;font-weight:700;margin-bottom:14px;">💼 Saldo Per Alokasi</div>
            @foreach($banks as $b)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid rgba(38,51,73,.5);">
                <span style="font-size:13.5px;font-weight:500;">🏦 {{ $b->alokasi_bank }}</span>
                <span style="font-size:14px;font-weight:700;color:var(--green);">Rp {{ number_format($b->saldo, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection

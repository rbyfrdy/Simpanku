@extends('layouts.app')
@section('title', 'Edit Target')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>✏️ Edit Target Impian</h1>
            <p>Perbarui detail target impianmu.</p>
        </div>
        <a href="{{ route('target.index') }}" class="btn btn-ghost btn-sm">⬅ Kembali</a>
    </div>

    <div style="max-width:500px;margin:0 auto;">
        <div class="card">
            <form action="{{ route('target.update', $target->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="form-group">
                    <label>🏆 Nama Impian</label>
                    <input class="form-control" type="text" name="target_nama" value="{{ old('target_nama', $target->nama_target) }}" placeholder="contoh : beli laptop baru">
                    <span style='color:red;font-size:12px;'>* Nama impian harus diisi</span>
                </div>
                <div class="form-group">
                    <label>💰 Dana yang Dibutuhkan (Rp)</label>
                    <input class="form-control" type="number" name="target_jumlah" value="{{ old('target_jumlah', $target->jumlah_target) }}" min="10000" placeholder="contoh : 1000000">
                    <span style='color:red;font-size:12px;'>* Dana minimal Rp 10.000</span>
                </div>
                <div class="form-group">
                    <label>⏳ Jangka Waktu (Bulan)</label>
                    <input class="form-control" type="number" name="jangka_waktu" value="{{ old('jangka_waktu', $target->jangka_waktu) }}" min="1" max="99" placeholder="contoh : 12">
                    <span style='color:red;font-size:12px;'>* Jangka waktu harus antara 1-99 bulan</span>
                </div>
                <div class="form-group">
                    <label>📝 Keterangan</label>
                    <textarea class="form-control" name="keterangan" rows="2">{{ old('keterangan', $target->keterangan) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="padding:13px;">💾 Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection

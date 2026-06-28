@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>👤 Profil Saya</h1>
            <p>Kelola informasi akun dan datamu.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm">⬅ Dashboard</a>
    </div>

    <div class="grid-2">
        {{-- Info Card --}}
        <div class="card" style="display:flex;flex-direction:column;align-items:center;padding:36px;text-align:center;">
            <div style="width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--purple));display:flex;align-items:center;justify-content:center;font-size:36px;margin-bottom:18px;">
                {{ strtoupper(substr($user->username, 0, 1)) }}
            </div>
            <div style="font-size:22px;font-weight:800;">{{ $user->username }}</div>
            @if($user->pekerjaan)<div style="color:var(--muted);font-size:13px;margin-top:4px;">{{ $user->pekerjaan }} @if($user->umur)• {{ $user->umur }} tahun @endif</div>@endif
            @if($user->email)<div style="color:var(--accent);font-size:13px;margin-top:6px;">📧 {{ $user->email }}</div>@endif
            @if($user->no_hp)<div style="color:var(--muted);font-size:13px;margin-top:3px;">📱 {{ $user->no_hp }}</div>@endif

            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:28px;width:100%;">
                <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:14px;">
                    <div style="font-size:18px;font-weight:800;color:var(--accent);">Rp {{ number_format($totalSaldo/1e6, 1) }}jt</div>
                    <div style="font-size:11px;color:var(--muted);margin-top:3px;">Total Saldo</div>
                </div>
                <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:14px;">
                    <div style="font-size:22px;font-weight:800;color:var(--green);">{{ $totalTransaksi }}</div>
                    <div style="font-size:11px;color:var(--muted);margin-top:3px;">Transaksi</div>
                </div>
                <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:14px;">
                    <div style="font-size:22px;font-weight:800;color:var(--yellow);">{{ $totalTarget }}</div>
                    <div style="font-size:11px;color:var(--muted);margin-top:3px;">Target</div>
                </div>
            </div>

            @if($user->motivasi)
            <div style="background:rgba(59,158,255,.07);border:1px solid rgba(59,158,255,.2);border-radius:12px;padding:16px;margin-top:20px;width:100%;text-align:left;">
                <div style="font-size:12px;color:var(--accent);font-weight:600;margin-bottom:6px;">💡 MOTIVASI MENABUNG</div>
                <p style="font-size:13px;color:var(--muted);line-height:1.6;">{{ $user->motivasi }}</p>
            </div>
            @endif
        </div>

        {{-- Edit Form --}}
        <div class="card">
            <div style="font-size:16px;font-weight:700;margin-bottom:20px;color:var(--accent);">✏️ Edit Informasi</div>
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf @method('PUT')

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label>📧 Email</label>
                        <input class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="email@kamu.com">
                    </div>
                    <div class="form-group">
                        <label>📱 No. HP</label>
                        <input class="form-control" type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="08xx">
                    </div>
                    <div class="form-group">
                        <label>💼 Pekerjaan</label>
                        <input class="form-control" type="text" name="pekerjaan" value="{{ old('pekerjaan', $user->pekerjaan) }}" placeholder="Karyawan / Mahasiswa">
                    </div>
                    <div class="form-group">
                        <label>🎂 Umur</label>
                        <input class="form-control" type="number" name="umur" value="{{ old('umur', $user->umur) }}" placeholder="21" min="5" max="120">
                    </div>
                </div>

                <div class="form-group">
                    <label>💰 Sumber Pendapatan</label>
                    <input class="form-control" type="text" name="sumber_income" value="{{ old('sumber_income', $user->sumber_income) }}" placeholder="Gaji, freelance, uang jajan...">
                </div>
                <div class="form-group">
                    <label>🏠 Alamat</label>
                    <textarea class="form-control" name="alamat" rows="2">{{ old('alamat', $user->alamat) }}</textarea>
                </div>
                <div class="form-group">
                    <label>🎯 Motivasi Menabung</label>
                    <textarea class="form-control" name="motivasi" rows="2">{{ old('motivasi', $user->motivasi) }}</textarea>
                </div>

                <div style="border-top:1px solid var(--border);margin:20px 0;padding-top:20px;">
                    <div style="font-size:13px;font-weight:700;color:var(--muted);margin-bottom:14px;">🔑 GANTI PASSWORD (kosongkan jika tidak ingin ganti)</div>
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input class="form-control" type="password" name="password" placeholder="Min. 6 karakter">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="padding:13px;">
                    💾 Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

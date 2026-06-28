@extends('layouts.app')
@section('title', 'Profil Saya')

@section('extra-styles')
<style>
.foto-wrap {
    position: relative;
    width: 110px;
    height: 110px;
    margin: 0 auto 18px;
}
.foto-wrap img {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--accent);
}
.foto-placeholder {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), var(--purple));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    font-weight: 800;
    color: #fff;
    border: 3px solid var(--accent);
}
.foto-btn {
    position: absolute;
    bottom: 4px;
    right: 4px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--accent);
    border: 2px solid var(--bg);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 14px;
    transition: .2s;
}
.foto-btn:hover { background: #2d8de0; transform: scale(1.1); }
#foto-input { display: none; }
.preview-wrap { display: none; text-align: center; margin-top: 12px; }
.preview-wrap img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 2px solid var(--green); }
.preview-wrap p { font-size: 11px; color: var(--green); margin-top: 5px; }
</style>
@endsection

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

            {{-- Foto Profil --}}
            <div class="foto-wrap">
                @if($user->foto && file_exists(public_path('uploads/foto/'.$user->foto)))
                    <img src="{{ asset('uploads/foto/'.$user->foto) }}?v={{ time() }}" alt="Foto Profil" id="foto-preview-show">
                @else
                    <div class="foto-placeholder" id="foto-placeholder">
                        {{ strtoupper(substr($user->username, 0, 1)) }}
                    </div>
                @endif
                <label class="foto-btn" for="foto-input" title="Ganti foto">📷</label>
            </div>

            <div style="font-size:22px;font-weight:800;">{{ $user->username }}</div>
            @if($user->pekerjaan)
                <div style="color:var(--muted);font-size:13px;margin-top:4px;">
                    {{ $user->pekerjaan }} @if($user->umur)• {{ $user->umur }} tahun @endif
                </div>
            @endif
            @if($user->email)
                <div style="color:var(--accent);font-size:13px;margin-top:6px;">📧 {{ $user->email }}</div>
            @endif
            @if($user->no_hp)
                <div style="color:var(--muted);font-size:13px;margin-top:3px;">📱 {{ $user->no_hp }}</div>
            @endif

            {{-- Stats --}}
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:28px;width:100%;">
                <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:14px;">
                    <div style="font-size:18px;font-weight:800;color:var(--accent);">Rp {{ number_format($totalSaldo/1e6,1) }}jt</div>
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

            {{-- Tombol hapus foto --}}
            @if($user->foto)
            <form action="{{ route('profile.update') }}" method="POST" style="margin-top:14px;width:100%;">
                @csrf @method('PUT')
                <input type="hidden" name="hapus_foto" value="1">
                <button type="submit" class="btn btn-ghost btn-sm btn-full" style="color:var(--red);border-color:rgba(249,96,96,.3);"
                    onclick="return confirm('Hapus foto profil?')">
                    🗑️ Hapus Foto
                </button>
            </form>
            @endif

            {{-- Danger Zone --}}
            <div style="margin-top:20px;padding:20px;background:rgba(249,96,96,.05);border:1px solid rgba(249,96,96,.2);border-radius:14px;width:100%;text-align:left;">
                <div style="font-size:14px;font-weight:700;color:var(--red);margin-bottom:6px;">⚠️ Danger Zone</div>
                <p style="font-size:12.5px;color:var(--muted);margin-bottom:14px;line-height:1.6;">
                    Menghapus akun akan menghapus <strong style="color:var(--red);">semua data tabungan, target, dan riwayat transaksi</strong> secara permanen. Tindakan ini <strong style="color:var(--red);">tidak dapat dibatalkan</strong>.
                </p>
                <button type="button"
                    onclick="document.getElementById('modal-hapus').style.display='flex'"
                    class="btn btn-red btn-sm">
                    🗑️ Hapus Akun Saya
                </button>
            </div>
        </div>

        {{-- Edit Form --}}
        <div class="card">
            <div style="font-size:16px;font-weight:700;margin-bottom:20px;color:var(--accent);">✏️ Edit Informasi</div>
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                {{-- Hidden input foto --}}
                <input type="file" id="foto-input" name="foto" accept="image/jpg,image/jpeg,image/png,image/webp">

                {{-- Preview foto sebelum upload --}}
                <div class="preview-wrap" id="preview-wrap">
                    <img id="foto-preview" src="" alt="Preview">
                    <p>✅ Foto siap diupload — klik Simpan</p>
                </div>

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

{{-- Modal Hapus Akun --}}
<div id="modal-hapus" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:999;align-items:center;justify-content:center;padding:20px;">
    <div style="background:var(--card);border:1px solid rgba(249,96,96,.4);border-radius:20px;padding:32px;max-width:420px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,.5);">
        <div style="font-size:40px;text-align:center;margin-bottom:14px;">⚠️</div>
        <h2 style="font-size:18px;font-weight:800;text-align:center;color:var(--red);margin-bottom:8px;">Hapus Akun?</h2>
        <p style="font-size:13px;color:var(--muted);text-align:center;margin-bottom:24px;line-height:1.6;">
            Semua data akan <strong style="color:var(--red);">dihapus permanen</strong>.<br>
            Masukkan password untuk konfirmasi.
        </p>
        <form action="{{ route('profile.destroy') }}" method="POST">
            @csrf @method('DELETE')
            <div class="form-group">
                <label>🔑 Password Kamu</label>
                <input class="form-control {{ $errors->has('konfirmasi_password') ? 'is-invalid' : '' }}"
                    type="password" name="konfirmasi_password"
                    placeholder="Masukkan password kamu">
                @error('konfirmasi_password')
                    <span style="color:var(--red);font-size:12px;margin-top:4px;display:block;">{{ $message }}</span>
                @enderror
            </div>
            <div style="display:flex;gap:10px;margin-top:20px;">
                <button type="button"
                    onclick="document.getElementById('modal-hapus').style.display='none'"
                    class="btn btn-ghost" style="flex:1;justify-content:center;">
                    Batal
                </button>
                <button type="submit" class="btn btn-red" style="flex:1;justify-content:center;">
                    🗑️ Ya, Hapus!
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
// Preview foto sebelum upload
document.getElementById('foto-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(ev) {
        document.getElementById('foto-preview').src = ev.target.result;
        document.getElementById('preview-wrap').style.display = 'block';
        const showEl = document.getElementById('foto-preview-show');
        const placeholder = document.getElementById('foto-placeholder');
        if (showEl) {
            showEl.src = ev.target.result;
        } else if (placeholder) {
            placeholder.style.overflow = 'hidden';
            placeholder.innerHTML = '<img src="'+ev.target.result+'" style="width:110px;height:110px;object-fit:cover;border-radius:50%;">';
        }
    };
    reader.readAsDataURL(file);
});

// Tutup modal kalau klik di luar
document.getElementById('modal-hapus').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});

// Buka modal otomatis kalau ada error password
@if($errors->has('konfirmasi_password'))
    document.getElementById('modal-hapus').style.display = 'flex';
@endif
</script>
@endsection
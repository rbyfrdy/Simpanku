<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — SIMPANKU</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:#0b1120; --card:#1a2234; --text:#f0f6ff; --muted:#8899b4;
            --accent:#3b9eff; --green:#22d3a4; --red:#f96060; --border:#263349;
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body {
            background:var(--bg); color:var(--text); min-height:100vh;
            padding:40px 20px;
            background-image:
                radial-gradient(circle at 20% 10%, rgba(59,158,255,.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 90%, rgba(167,139,250,.07) 0%, transparent 50%);
        }
        .register-wrap { width:100%; max-width:720px; margin:0 auto; }
        .brand { text-align:center; margin-bottom:28px; }
        .brand h1 { font-size:28px; font-weight:800; color:var(--accent); letter-spacing:2px; }
        .brand p { color:var(--muted); font-size:13.5px; margin-top:5px; }
        .card { background:var(--card); border:1px solid var(--border); border-radius:22px; padding:36px 32px; box-shadow:0 20px 60px rgba(0,0,0,.4); animation:slideUp .45s ease; }
        @keyframes slideUp { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }
        .section-title { font-size:12px; font-weight:700; color:var(--accent); text-transform:uppercase; letter-spacing:1px; margin:24px 0 16px; padding-bottom:8px; border-bottom:1px solid var(--border); }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .full { grid-column:1/-1; }
        @media(max-width:580px) { .form-grid { grid-template-columns:1fr; } .full { grid-column:1; } }
        .form-group { margin-bottom:0; }
        label { display:block; font-size:11.5px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.5px; margin-bottom:7px; }
        .form-control {
            width:100%; padding:12px 15px; border-radius:11px;
            border:1.5px solid var(--border); background:rgba(11,17,32,.8);
            color:var(--text); font-size:14px; outline:none; transition:.2s;
            font-family:'Poppins',sans-serif;
        }
        .form-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,158,255,.15); }
        .form-control::placeholder { color:#3d5170; }
        textarea.form-control { resize:vertical; min-height:80px; }
        .input-wrap { position:relative; }
        .eye-btn { position:absolute; right:14px; top:50%; transform:translateY(-50%); cursor:pointer; font-size:17px; user-select:none; color:var(--muted); }
        .strength { font-size:11px; margin-top:4px; text-align:right; font-weight:600; color:var(--muted); }
        .alert-error { background:rgba(249,96,96,.1); color:var(--red); border:1px solid rgba(249,96,96,.25); border-radius:11px; padding:12px 16px; font-size:13px; text-align:center; margin-bottom:20px; }
        .is-invalid { border-color:var(--red) !important; }
        .invalid-feedback { color:var(--red); font-size:11px; margin-top:4px; display:block; }
        .btn-register { width:100%; padding:14px; border:none; border-radius:12px; background:linear-gradient(135deg, var(--accent), #2d8de0); color:#fff; font-size:15px; font-weight:700; cursor:pointer; transition:.25s; margin-top:24px; }
        .btn-register:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(59,158,255,.35); }
        .login-link { text-align:center; margin-top:22px; padding-top:18px; border-top:1px solid var(--border); font-size:13.5px; color:var(--muted); }
        .login-link a { color:var(--accent); font-weight:600; text-decoration:none; }
        .login-link a:hover { text-decoration:underline; }
    </style>
</head>
<body>
<div class="register-wrap">
    <div class="brand">
        <h1>💳 SIMPANKU</h1>
        <p>Mulai perjalanan menabungmu hari ini 🚀</p>
    </div>

    <div class="card">
        @if($errors->any())
            <div class="alert-error">⚠️ {{ $errors->first() }}</div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" id="regForm">
            @csrf

            <div class="section-title">🔑 Data Login</div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Username *</label>
                    <input class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                        type="text" name="username" value="{{ old('username') }}"
                        placeholder="Pilih username unik" required autocomplete="off">
                    @error('username')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>Password *</label>
                    <div class="input-wrap">
                        <input class="form-control" type="password" id="pwd" name="password"
                            placeholder="Min. 6 karakter" required>
                        <span class="eye-btn" onclick="togglePwd()">👁️</span>
                    </div>
                    <div class="strength" id="strengthText">Kekuatan: belum diisi</div>
                    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="section-title">👤 Data Profil (Opsional)</div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Alamat Email</label>
                    <input class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="kamu@email.com">
                </div>
                <div class="form-group">
                    <label>No. HP / WA</label>
                    <input class="form-control" type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                </div>
                <div class="form-group">
                    <label>Pekerjaan</label>
                    <input class="form-control" type="text" name="pekerjaan" value="{{ old('pekerjaan') }}" placeholder="Mahasiswa / Karyawan">
                </div>
                <div class="form-group">
                    <label>Umur (Tahun)</label>
                    <input class="form-control" type="number" name="umur" value="{{ old('umur') }}" placeholder="21" min="5" max="120">
                </div>
                <div class="form-group full">
                    <label>Sumber Pendapatan</label>
                    <input class="form-control" type="text" name="sumber_income" value="{{ old('sumber_income') }}" placeholder="Gaji bulanan, uang jajan, freelance...">
                </div>
                <div class="form-group full">
                    <label>Alamat</label>
                    <textarea class="form-control" name="alamat" placeholder="Alamat domisili saat ini...">{{ old('alamat') }}</textarea>
                </div>
                <div class="form-group full">
                    <label>🎯 Motivasi Menabung</label>
                    <textarea class="form-control" name="motivasi" placeholder="Apa yang ingin kamu wujudkan dengan menabung?">{{ old('motivasi') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn-register">🚀 Daftar Sekarang</button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</div>
<script>
function togglePwd(){
    const i = document.getElementById('pwd');
    i.type = i.type === 'password' ? 'text' : 'password';
}
const pwd = document.getElementById('pwd');
const str = document.getElementById('strengthText');
pwd.addEventListener('input', () => {
    const v = pwd.value;
    if (!v) { str.textContent = 'Kekuatan: belum diisi'; str.style.color = '#8899b4'; return; }
    if (v.length < 6) { str.textContent = 'Kekuatan: terlalu pendek ❌'; str.style.color = '#f96060'; return; }
    if (v.length >= 8 && /[A-Z]/.test(v) && /[0-9]/.test(v)) { str.textContent = 'Kekuatan: sangat kuat 💪'; str.style.color = '#22d3a4'; }
    else if (v.length >= 8) { str.textContent = 'Kekuatan: kuat 👍'; str.style.color = '#3b9eff'; }
    else { str.textContent = 'Kekuatan: sedang ⚠️'; str.style.color = '#f7c948'; }
});
</script>
</body>
</html>

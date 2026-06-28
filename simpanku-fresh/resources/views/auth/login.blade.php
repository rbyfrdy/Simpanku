<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIMPANKU</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:#0b1120; --card:#1a2234; --text:#f0f6ff; --muted:#8899b4;
            --accent:#3b9eff; --green:#22d3a4; --red:#f96060; --border:#263349;
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body {
            background:var(--bg); color:var(--text); min-height:100vh;
            display:flex; align-items:center; justify-content:center; padding:20px;
            background-image:
                radial-gradient(circle at 20% 20%, rgba(59,158,255,.12) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(34,211,164,.08) 0%, transparent 50%);
        }
        .login-wrap { width:100%; max-width:420px; }
        .brand { text-align:center; margin-bottom:32px; }
        .brand h1 { font-size:32px; font-weight:800; color:var(--accent); letter-spacing:2px; }
        .brand p { color:var(--muted); font-size:14px; margin-top:6px; }

        .card {
            background:var(--card); border:1px solid var(--border);
            border-radius:22px; padding:36px 32px;
            box-shadow:0 20px 60px rgba(0,0,0,.4);
            animation: slideUp .45s ease;
        }
        @keyframes slideUp { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }

        .form-group { margin-bottom:20px; }
        .form-group label { display:block; font-size:12px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.6px; margin-bottom:8px; }
        .input-wrap { position:relative; }
        .form-control {
            width:100%; padding:13px 16px; border-radius:12px;
            border:1.5px solid var(--border); background:rgba(11,17,32,.8);
            color:var(--text); font-size:14px; outline:none; transition:.2s;
            font-family:'Poppins',sans-serif;
        }
        .form-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,158,255,.15); }
        .form-control::placeholder { color:#3d5170; }
        .eye-btn { position:absolute; right:14px; top:50%; transform:translateY(-50%); cursor:pointer; font-size:17px; user-select:none; color:var(--muted); transition:.2s; }
        .eye-btn:hover { color:var(--text); }

        .alert-error {
            background:rgba(249,96,96,.1); color:var(--red);
            border:1px solid rgba(249,96,96,.25); border-radius:11px;
            padding:12px 16px; font-size:13px; text-align:center;
            margin-bottom:20px;
        }
        .alert-success {
            background:rgba(34,211,164,.1); color:var(--green);
            border:1px solid rgba(34,211,164,.25); border-radius:11px;
            padding:12px 16px; font-size:13px; text-align:center;
            margin-bottom:20px;
        }

        .btn-login {
            width:100%; padding:14px; border:none; border-radius:12px;
            background:linear-gradient(135deg, #22d3a4, #16a880);
            color:#0d2f27; font-size:15px; font-weight:700; cursor:pointer;
            transition:.25s; letter-spacing:.3px; margin-top:8px;
        }
        .btn-login:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(34,211,164,.35); }

        .register-link { text-align:center; margin-top:24px; padding-top:20px; border-top:1px solid var(--border); font-size:13.5px; color:var(--muted); }
        .register-link a { color:var(--accent); font-weight:600; text-decoration:none; }
        .register-link a:hover { text-decoration:underline; }

        .strength { font-size:11px; margin-top:5px; text-align:right; font-weight:600; color:var(--muted); }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="brand">
        <h1>💳 SIMPANKU</h1>
        <p>Kelola tabunganmu dengan cerdas</p>
    </div>

    <div class="card">
        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif
        @if($errors->has('auth'))
            <div class="alert-error">⚠️ {{ $errors->first('auth') }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Username</label>
                <input class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                    type="text" name="username" value="{{ old('username') }}"
                    placeholder="Masukkan username" required autocomplete="off">
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <input class="form-control" type="password" id="pwd" name="password"
                        placeholder="Masukkan password" required>
                    <span class="eye-btn" onclick="togglePwd()">👁️</span>
                </div>
            </div>

            <button type="submit" class="btn-login">Masuk Sekarang</button>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </div>
</div>
<script>
function togglePwd(){
    const i = document.getElementById('pwd');
    i.type = i.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan | SIMPANKU</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body {
            background:#0b1120; color:#f0f6ff; min-height:100vh;
            display:flex; align-items:center; justify-content:center; text-align:center; padding:20px;
        }
        .wrap { max-width:420px; }
        .code { font-size:100px; font-weight:800; color:#3b9eff; line-height:1; margin-bottom:16px; }
        h1 { font-size:22px; font-weight:700; margin-bottom:10px; }
        p { color:#8899b4; font-size:14px; margin-bottom:28px; }
        .btn {
            display:inline-flex; align-items:center; gap:8px; padding:12px 28px;
            background:#3b9eff; color:#fff; border-radius:12px; text-decoration:none;
            font-weight:600; font-size:14px; transition:.2s;
        }
        .btn:hover { background:#2d8de0; transform:translateY(-2px); }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="code">404</div>
        <h1>Halaman Tidak Ditemukan</h1>
        <p>Halaman yang kamu cari tidak ada atau sudah dipindahkan.</p>
        <a href="{{ url('/dashboard') }}" class="btn">🏠 Kembali ke Dashboard</a>
    </div>
</body>
</html>

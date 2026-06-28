<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMPANKU') — Tabungan Cerdas</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg: #0b1120;
            --bg2: #111827;
            --card: #1a2234;
            --card2: #1f2b3e;
            --text: #f0f6ff;
            --muted: #8899b4;
            --accent: #3b9eff;
            --accent2: #60c7f9;
            --green: #22d3a4;
            --red: #f96060;
            --yellow: #f7c948;
            --purple: #a78bfa;
            --border: #263349;
            --shadow: 0 8px 32px rgba(0,0,0,0.35);
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }

        body { background:var(--bg); color:var(--text); min-height:100vh; }

        /* ===== NAVBAR ===== */
        .navbar {
            display:flex; justify-content:space-between; align-items:center;
            padding:0 5%; height:64px;
            background:var(--card); border-bottom:1px solid var(--border);
            position:sticky; top:0; z-index:200;
            backdrop-filter:blur(12px);
        }
        .brand {
            font-size:20px; font-weight:800; color:var(--accent);
            display:flex; align-items:center; gap:8px; text-decoration:none;
            letter-spacing:1px;
        }
        .brand span { color:var(--text); }
        .nav-links { display:flex; gap:6px; align-items:center; }
        .nav-links a {
            color:var(--muted); text-decoration:none; font-weight:500;
            font-size:13.5px; padding:7px 14px; border-radius:10px;
            transition:.2s; white-space:nowrap;
        }
        .nav-links a:hover { color:var(--text); background:var(--card2); }
        .nav-links a.active { color:var(--accent); background:rgba(59,158,255,.12); }
        .btn-nav-green  { background:rgba(34,211,164,.15) !important; color:var(--green) !important; }
        .btn-nav-green:hover  { background:var(--green) !important; color:#fff !important; }
        .btn-nav-red    { background:rgba(249,96,96,.15) !important; color:var(--red) !important; }
        .btn-nav-red:hover    { background:var(--red) !important; color:#fff !important; }
        .btn-nav-logout { color:var(--muted) !important; font-size:18px; padding:7px 10px !important; }

        /* ===== CONTAINER ===== */
        .container { padding:28px 5%; max-width:1400px; margin:0 auto; }

        /* ===== TOAST ALERT ===== */
        .toast-wrap { position:fixed; top:76px; right:24px; z-index:999; display:flex; flex-direction:column; gap:10px; }
        .toast {
            padding:14px 20px; border-radius:12px; font-size:13.5px; font-weight:500;
            display:flex; align-items:center; gap:10px;
            animation: slideIn .3s ease, fadeOut .4s ease 3.6s forwards;
            max-width:340px; box-shadow:var(--shadow);
        }
        .toast-success { background:rgba(34,211,164,.15); color:var(--green); border:1px solid rgba(34,211,164,.3); }
        .toast-error   { background:rgba(249,96,96,.15);  color:var(--red);   border:1px solid rgba(249,96,96,.3); }
        @keyframes slideIn { from{opacity:0;transform:translateX(20px)} to{opacity:1;transform:translateX(0)} }
        @keyframes fadeOut { from{opacity:1} to{opacity:0;pointer-events:none} }

        /* ===== CARDS ===== */
        .card {
            background:var(--card); border:1px solid var(--border);
            border-radius:18px; padding:24px;
            box-shadow:var(--shadow);
        }
        .card-sm { padding:18px 20px; border-radius:14px; }

        /* ===== BUTTONS ===== */
        .btn {
            display:inline-flex; align-items:center; gap:8px;
            padding:11px 22px; border-radius:11px; font-size:14px;
            font-weight:600; cursor:pointer; border:none; transition:.2s;
            text-decoration:none;
        }
        .btn:hover { transform:translateY(-1px); }
        .btn-primary { background:var(--accent); color:#fff; }
        .btn-primary:hover { background:#2d8de0; box-shadow:0 6px 20px rgba(59,158,255,.4); }
        .btn-green  { background:var(--green); color:#0d2f27; }
        .btn-green:hover { background:#1dbf94; box-shadow:0 6px 20px rgba(34,211,164,.4); }
        .btn-red    { background:var(--red); color:#fff; }
        .btn-red:hover   { background:#e04848; box-shadow:0 6px 20px rgba(249,96,96,.4); }
        .btn-ghost  { background:var(--card2); color:var(--text); border:1px solid var(--border); }
        .btn-ghost:hover { background:var(--border); }
        .btn-sm     { padding:7px 14px; font-size:12px; border-radius:8px; }
        .btn-full   { width:100%; justify-content:center; }

        /* ===== FORM ===== */
        .form-group { margin-bottom:18px; }
        .form-group label { display:block; font-size:12.5px; font-weight:600; color:var(--muted); margin-bottom:7px; text-transform:uppercase; letter-spacing:.5px; }
        .form-control {
            width:100%; padding:12px 15px; border-radius:11px;
            border:1.5px solid var(--border); background:var(--bg2);
            color:var(--text); font-size:14px; outline:none; transition:.2s;
            font-family:'Poppins',sans-serif;
        }
        .form-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,158,255,.15); }
        .form-control::placeholder { color:#3d5170; }
        .form-control option { background:var(--card); }
        .invalid-feedback { color:var(--red); font-size:12px; margin-top:5px; display:block; }
        .is-invalid { border-color:var(--red) !important; }

        /* ===== BADGE ===== */
        .badge { display:inline-flex; align-items:center; gap:4px; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
        .badge-blue   { background:rgba(59,158,255,.15); color:var(--accent); }
        .badge-green  { background:rgba(34,211,164,.15); color:var(--green); }
        .badge-red    { background:rgba(249,96,96,.15);  color:var(--red); }
        .badge-yellow { background:rgba(247,201,72,.15); color:var(--yellow); }
        .badge-purple { background:rgba(167,139,250,.15); color:var(--purple); }

        /* ===== PROGRESS BAR ===== */
        .progress-wrap { width:100%; height:8px; background:var(--border); border-radius:20px; overflow:hidden; margin-top:8px; }
        .progress-fill { height:100%; background:linear-gradient(90deg, var(--accent), var(--purple)); border-radius:20px; transition:width 1s ease; }

        /* ===== PAGE HEADER ===== */
        .page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px; }
        .page-header h1 { font-size:22px; font-weight:700; }
        .page-header p { color:var(--muted); font-size:13px; margin-top:3px; }

        /* ===== STAT WIDGET ===== */
        .stat-label { font-size:12px; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:.5px; margin-bottom:8px; }
        .stat-value { font-size:28px; font-weight:800; letter-spacing:-.5px; }
        .stat-sub   { font-size:12px; color:var(--muted); margin-top:6px; }

        /* ===== TABLE ===== */
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        th { padding:12px 16px; text-align:left; font-size:12px; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:.5px; border-bottom:1px solid var(--border); white-space:nowrap; }
        td { padding:13px 16px; font-size:13.5px; border-bottom:1px solid rgba(38,51,73,.6); vertical-align:middle; }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:rgba(59,158,255,.04); }

        /* ===== GRID ===== */
        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
        .grid-3 { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
        .grid-auto { display:grid; grid-template-columns:repeat(auto-fit, minmax(280px,1fr)); gap:20px; }
        @media(max-width:900px) { .grid-2,.grid-3 { grid-template-columns:1fr; } }
        @media(max-width:600px) { .nav-links a:not(.btn-nav-green):not(.btn-nav-red):not(.btn-nav-logout) { display:none; } }

        /* ===== HISTORY ITEM ===== */
        .history-item { display:flex; align-items:center; justify-content:space-between; padding:14px 0; border-bottom:1px solid rgba(38,51,73,.5); }
        .history-item:last-child { border-bottom:none; }
        .history-icon { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
        .history-info { margin-left:13px; flex:1; min-width:0; }
        .history-info .name { font-size:13.5px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .history-badges { display:flex; gap:5px; margin-top:4px; flex-wrap:wrap; }
        .history-amount { font-size:14px; font-weight:700; white-space:nowrap; }
        .history-date   { font-size:11px; color:var(--muted); margin-top:2px; text-align:right; }

        @yield('extra-styles')
    </style>
    @yield('head-extra')
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <a href="{{ route('dashboard') }}" class="brand">💳 <span>SIMPAN</span>KU</a>
    <div class="nav-links">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('target.index') }}" class="{{ request()->routeIs('target.*') ? 'active' : '' }}">Target</a>
        <a href="{{ route('laporan') }}" class="{{ request()->routeIs('laporan') ? 'active' : '' }}">Laporan</a>
        <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">Profil</a>
        <a href="{{ route('tabungan.add') }}" class="btn-nav-green">+ Tabung</a>
        <a href="{{ route('tabungan.tarik') }}" class="btn-nav-red">− Tarik</a>
        <a href="{{ route('grup.index') }}" class="{{ request()->routeIs('grup.*') ? 'active' : '' }}">👥 Grup</a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
            @csrf
            <button type="submit" class="btn btn-nav-logout" style="background:none;border:none;cursor:pointer;font-size:18px;" title="Logout">⏻</button>
        </form>
    </div>
</nav>

{{-- TOAST NOTIFICATIONS --}}
<div class="toast-wrap">
    @if(session('success'))
        <div class="toast toast-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="toast toast-error">⚠️ {{ session('error') }}</div>
    @endif
    @foreach($errors->all() as $error)
        <div class="toast toast-error">⚠️ {{ $error }}</div>
    @endforeach
</div>

{{-- PAGE CONTENT --}}
@yield('content')

<script>
    // Auto-dismiss toasts
    setTimeout(() => {
        document.querySelectorAll('.toast').forEach(t => t.style.display = 'none');
    }, 4000);

    // Format Rupiah input
    function formatRupiah(input) {
        let val = input.value.replace(/\D/g, '');
        input.value = val;
    }
</script>
@yield('scripts')
</body>
</html>

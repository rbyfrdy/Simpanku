@extends('layouts.app')
@section('title', 'Grup Tabungan')

@section('extra-styles')
<style>
.grup-card {
    background:var(--card); border:1px solid var(--border); border-radius:18px;
    padding:22px; transition:.2s; position:relative; overflow:hidden;
}
.grup-card:hover { border-color:var(--accent); transform:translateY(-2px); box-shadow:0 12px 40px rgba(0,0,0,.4); }
.grup-card::before {
    content:''; position:absolute; top:0; left:0; right:0; height:3px;
    background:linear-gradient(90deg, var(--accent), var(--purple));
}
.grup-card.selesai::before { background:linear-gradient(90deg, var(--green), #34d399); }
.grup-card.ditutup::before { background:rgba(148,163,184,.3); }
.grup-kode {
    display:inline-flex; align-items:center; gap:6px;
    background:rgba(59,158,255,.1); border:1px solid rgba(59,158,255,.2);
    color:var(--accent); border-radius:8px; padding:4px 10px;
    font-size:13px; font-weight:700; letter-spacing:2px; cursor:pointer;
    transition:.2s;
}
.grup-kode:hover { background:rgba(59,158,255,.2); }
.anggota-avatars { display:flex; }
.anggota-avatar {
    width:32px; height:32px; border-radius:50%;
    background:linear-gradient(135deg, var(--accent), var(--purple));
    display:flex; align-items:center; justify-content:center;
    font-size:12px; font-weight:700; color:#fff;
    margin-left:-8px; border:2px solid var(--card);
    flex-shrink:0;
}
.anggota-avatar:first-child { margin-left:0; }
.empty-state {
    text-align:center; padding:48px 24px;
    color:var(--muted); font-size:14px;
}
.empty-state .icon { font-size:48px; margin-bottom:12px; }
</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h1>👥 Grup Tabungan</h1>
            <p>Menabung bersama, target lebih mudah tercapai!</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('grup.join') }}" class="btn btn-ghost">🔑 Join Grup</a>
            <a href="{{ route('grup.create') }}" class="btn btn-primary">➕ Buat Grup</a>
        </div>
    </div>

    {{-- Grup yang saya buat --}}
    <div style="font-size:15px;font-weight:700;margin-bottom:16px;color:var(--yellow);">
        👑 Grup yang Kamu Buat <span style="color:var(--muted);font-weight:400;font-size:13px;">({{ $grupSaya->count() }} grup)</span>
    </div>

    @if($grupSaya->isEmpty())
        <div class="card empty-state" style="margin-bottom:24px;">
            <div class="icon">🏦</div>
            <p>Belum ada grup yang kamu buat.</p>
            <a href="{{ route('grup.create') }}" class="btn btn-primary" style="margin-top:16px;">Buat Grup Pertama</a>
        </div>
    @else
        <div class="grid-auto" style="margin-bottom:32px;">
            @foreach($grupSaya as $grup)
                @include('grup._card', ['grup' => $grup, 'username' => $username])
            @endforeach
        </div>
    @endif

    {{-- Grup yang saya ikuti --}}
    <div style="font-size:15px;font-weight:700;margin-bottom:16px;color:var(--accent);">
        🤝 Grup yang Kamu Ikuti <span style="color:var(--muted);font-weight:400;font-size:13px;">({{ $grupDiikuti->count() }} grup)</span>
    </div>

    @if($grupDiikuti->isEmpty())
        <div class="card empty-state">
            <div class="icon">🔑</div>
            <p>Belum ikut grup manapun. Minta kode dari temanmu!</p>
            <a href="{{ route('grup.join') }}" class="btn btn-ghost" style="margin-top:16px;">Join dengan Kode</a>
        </div>
    @else
        <div class="grid-auto">
            @foreach($grupDiikuti as $grup)
                @include('grup._card', ['grup' => $grup, 'username' => $username])
            @endforeach
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function copyKode(kode) {
    navigator.clipboard.writeText(kode).then(() => {
        showToast('Kode ' + kode + ' disalin!');
    });
}
function showToast(msg) {
    const t = document.createElement('div');
    t.className = 'toast toast-success';
    t.textContent = '✅ ' + msg;
    document.querySelector('.toast-wrap').appendChild(t);
    setTimeout(() => t.remove(), 3500);
}
</script>
@endsection
@php
    $total   = $grup->totalTerkumpul();
    $persen  = $grup->persenCapaian();
    $statusColor = match($grup->status) { 'selesai' => 'var(--green)', 'ditutup' => 'var(--muted)', default => 'var(--accent)' };
    $statusLabel = match($grup->status) { 'selesai' => '✅ Selesai', 'ditutup' => '🔒 Ditutup', default => '🟢 Aktif' };
@endphp

<div class="grup-card {{ $grup->status }}">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;gap:10px;">
        <div style="flex:1;min-width:0;">
            <a href="{{ route('grup.show', $grup->id) }}" style="text-decoration:none;">
                <div style="font-size:15px;font-weight:700;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ $grup->nama_grup }}
                </div>
            </a>
            @if($grup->deskripsi)
                <div style="font-size:12px;color:var(--muted);margin-top:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ $grup->deskripsi }}
                </div>
            @endif
        </div>
        <span class="badge" style="background:rgba(0,0,0,.2);color:{{ $statusColor }};flex-shrink:0;">{{ $statusLabel }}</span>
    </div>

    {{-- Kode grup --}}
    <div style="margin-bottom:14px;">
        <span class="grup-kode" onclick="copyKode('{{ $grup->kode_grup }}')" title="Klik untuk salin">
            📋 {{ $grup->kode_grup }}
        </span>
    </div>

    {{-- Progress --}}
    <div style="margin-bottom:14px;">
        <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--muted);margin-bottom:6px;">
            <span>Terkumpul</span>
            <span style="font-weight:700;color:var(--text);">{{ number_format($persen, 1) }}%</span>
        </div>
        <div class="progress-wrap">
            <div class="progress-fill" style="width:{{ $persen }}%;background:{{ $grup->status === 'selesai' ? 'linear-gradient(90deg,var(--green),#34d399)' : 'linear-gradient(90deg,var(--accent),var(--purple))' }};"></div>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:12px;margin-top:6px;">
            <span style="color:var(--green);font-weight:600;">Rp {{ number_format($total, 0, ',', '.') }}</span>
            <span style="color:var(--muted);">Target: Rp {{ number_format($grup->target_nominal, 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- Anggota avatars --}}
    <div style="display:flex;align-items:center;justify-content:space-between;">
        <div class="anggota-avatars">
            @foreach($grup->anggota->take(5) as $a)
                <div class="anggota-avatar" title="{{ $a->nama_tampilan }}">
                    {{ strtoupper(substr($a->nama_tampilan, 0, 1)) }}
                </div>
            @endforeach
            @if($grup->anggota->count() > 5)
                <div class="anggota-avatar" style="background:var(--card2);color:var(--muted);font-size:10px;">
                    +{{ $grup->anggota->count() - 5 }}
                </div>
            @endif
        </div>
        <div style="font-size:11px;color:var(--muted);">
            {{ $grup->anggota->count() }} anggota
            @if($grup->tanggal_target)
                · ⏰ {{ $grup->tanggal_target->format('d M Y') }}
            @endif
        </div>
    </div>
</div>
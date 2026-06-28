<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrupTabungan extends Model
{
    protected $table = 'grup_tabungan';

    protected $fillable = [
        'kode_grup', 'nama_grup', 'deskripsi',
        'target_nominal', 'tanggal_target',
        'dibuat_oleh', 'status',
    ];

    protected $casts = [
        'tanggal_target' => 'date',
        'target_nominal' => 'float',
    ];

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh', 'username');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(GrupAnggota::class, 'grup_id');
    }

    public function setoran(): HasMany
    {
        return $this->hasMany(GrupSetoran::class, 'grup_id');
    }

    public function totalTerkumpul(): float
    {
        return (float) $this->setoran()->sum('jumlah');
    }

    public function persenCapaian(): float
    {
        if ($this->target_nominal <= 0) return 0;
        return min(100, round(($this->totalTerkumpul() / $this->target_nominal) * 100, 1));
    }

    // Generate kode unik 8 karakter huruf kapital + angka
    public static function generateKode(): string
    {
        do {
            $kode = strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 8));
        } while (self::where('kode_grup', $kode)->exists());
        return $kode;
    }
}


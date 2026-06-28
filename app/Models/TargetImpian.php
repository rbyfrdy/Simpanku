<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TargetImpian extends Model
{
    protected $table = 'target_impian';

    protected $fillable = [
        'username', 'nama_target', 'jumlah_target', 'jangka_waktu', 'keterangan',
    ];

    protected $casts = [
        'jumlah_target' => 'float',
        'jangka_waktu'  => 'integer',
    ];

    public function tabungan(): HasMany
    {
        return $this->hasMany(Tabungan::class, 'id_target');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    // Accessor: total yang sudah terkumpul
    public function getTerkumpulAttribute(): float
    {
        return (float) $this->tabungan()->sum('jumlah');
    }

    // Accessor: persentase pencapaian
    public function getPersenAttribute(): float
    {
        if ($this->jumlah_target <= 0) return 0;
        return min(($this->terkumpul / $this->jumlah_target) * 100, 100);
    }

    // Accessor: rekomendasi per bulan
    public function getPerBulanAttribute(): float
    {
        $sisa = $this->jumlah_target - $this->terkumpul;
        if ($sisa <= 0 || $this->jangka_waktu <= 0) return 0;
        return ceil($sisa / $this->jangka_waktu);
    }
}

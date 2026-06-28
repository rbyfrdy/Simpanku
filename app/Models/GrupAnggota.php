<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GrupAnggota extends Model
{
    protected $table = 'grup_anggota';

    protected $fillable = [
        'grup_id', 'username', 'nama_tampilan', 'peran', 'joined_at',
    ];

    protected $casts = [
        'joined_at' => 'datetime',
    ];

    public function grup(): BelongsTo
    {
        return $this->belongsTo(GrupTabungan::class, 'grup_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    public function setoran(): HasMany
    {
        return $this->hasMany(GrupSetoran::class, 'anggota_id');
    }

    public function totalSetoran(): float
    {
        return (float) $this->setoran()->sum('jumlah');
    }
}


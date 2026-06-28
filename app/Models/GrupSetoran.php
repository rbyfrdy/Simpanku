<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrupSetoran extends Model
{
    protected $table = 'grup_setoran';

    protected $fillable = [
        'grup_id', 'anggota_id', 'nama_anggota', 'jumlah', 'keterangan', 'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah'  => 'float',
    ];

    public function grup(): BelongsTo
    {
        return $this->belongsTo(GrupTabungan::class, 'grup_id');
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(GrupAnggota::class, 'anggota_id');
    }
}


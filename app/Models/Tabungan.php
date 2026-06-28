<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tabungan extends Model
{
    protected $table = 'tabungan';

    protected $fillable = [
        'username', 'nama', 'jumlah', 'kategori',
        'tanggal', 'id_target', 'alokasi_bank',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah'  => 'float',
    ];

    public function target(): BelongsTo
    {
        return $this->belongsTo(TargetImpian::class, 'id_target');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    // Scope untuk pemasukan saja
    public function scopePemasukan($query)
    {
        return $query->where('jumlah', '>', 0);
    }

    // Scope untuk penarikan saja
    public function scopePenarikan($query)
    {
        return $query->where('jumlah', '<', 0);
    }
}

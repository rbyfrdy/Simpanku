<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = [
        'username', 'password', 'email', 'no_hp',
        'pekerjaan', 'umur', 'sumber_income', 'alamat', 'motivasi',
    ];

    protected $hidden = ['password'];

    // Relasi
    public function tabungan(): HasMany
    {
        return $this->hasMany(Tabungan::class, 'username', 'username');
    }

    public function targets(): HasMany
    {
        return $this->hasMany(TargetImpian::class, 'username', 'username');
    }
}

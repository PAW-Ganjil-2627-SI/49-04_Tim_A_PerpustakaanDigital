<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipeKeanggotaan extends Model
{
    protected $table = 'tipe_keanggotaans';

    protected $fillable = [
        'nama_tipe',
        'biaya',
        'durasi_bulan',
    ];

    public function anggotas(): HasMany
    {
        return $this->hasMany(Anggota::class);
    }
}

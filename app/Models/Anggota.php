<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Anggota extends Model
{
    protected $table = 'anggotas';

    protected $fillable = [
        'nomor_kartu',
        'nama',
        'email',
        'no_telepon',
        'alamat',
        'tanggal_daftar',
        'tanggal_berakhir',
        'tipe_keanggotaan_id',
    ];

    public function tipeKeanggotaan(): BelongsTo
    {
        return $this->belongsTo(TipeKeanggotaan::class);
    }
}

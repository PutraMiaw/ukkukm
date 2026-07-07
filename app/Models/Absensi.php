<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    // PASTIKAN BARIS INI ADA DAN SUDAH DI-SAVE:
    protected $table = 'absensi';

    protected $fillable = [
        'kegiatan_id',
        'user_id',
        'waktu_presensi',
        'status_kehadiran'
    ];

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

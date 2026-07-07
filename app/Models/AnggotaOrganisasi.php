<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // <-- Pastikan ini terimport

class AnggotaOrganisasi extends Model
{
    protected $table = 'anggota_organisasi';

    protected $fillable = [
        'user_id',
        'organisasi_id',
        'role',
        'nama_jabatan',
        'status_keanggotaan'
    ];

    // 💡 TAMBAHKAN FUNGSI RELASI INI:
    // Menghubungkan data pivot ke tabel induk organisasi
    public function organisasi(): BelongsTo
    {
        return $this->belongsTo(Organisasi::class, 'organisasi_id');
    }
    // 💡 TAMBAHKAN FUNGSI RELASI INI:
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}

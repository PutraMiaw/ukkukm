<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPoin extends Model
{
    protected $table = 'riwayat_poin';

    // Pastikan properti kolom ini sesuai dengan struktur tabel migrasi terbaru kita
    protected $fillable = [
        'user_id',
        'organisasi_id',
        'tanggal',
        'nama_kegiatan',
        'jumlah_poin',
        'keterangan',
        'status',
        'catatan_baak'
    ];

    /**
     * Relasi ke data Pengguna / Mahasiswa (Wajib ada agar tidak Undefined Relationship)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke data Organisasi / UKM / UKK
     */
    public function organisasi(): BelongsTo
    {
        return $this->belongsTo(Organisasi::class, 'organisasi_id');
    }
}

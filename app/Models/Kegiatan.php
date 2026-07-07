<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan'; // Sesuaikan dengan nama tabel asli di database-mu

    protected $fillable = [
        'organisasi_id',
        'nama_kegiatan',
        'deskripsi',
        'tempat',
        'poin',
        'waktu_mulai',
        'waktu_selesai',
        'visibilitas',
        'qr_token'
    ];

    /**
     * 🛠️ TAMBAHKAN FUNGSI RELASI INI
     * Menghubungkan satu kegiatan ke banyak data absensi anggota
     */
    public function absensi()
    {
        // Pastikan nama model target 'Absensi' sudah benar sesuai nama file di App\Models\Absensi
        return $this->hasMany(Absensi::class, 'kegiatan_id');
    }
    public function organisasi()
    {
        return $this->belongsTo(Organisasi::class, 'organisasi_id', 'id');
    }
}

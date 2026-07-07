<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Proposal extends Model
{
    protected $table = 'proposal';

    protected $fillable = [
        'organisasi_id',
        'judul_kegiatan',
        'file_pdf',
        'status',
        'catatan_admin'
    ];

    // 💡 Sambungkan relasi ke tabel induk organisasi
    public function organisasi(): BelongsTo
    {
        return $this->belongsTo(Organisasi::class, 'organisasi_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organisasi extends Model
{
    protected $table = 'organisasi';

    protected $fillable = [
        'nama_organisasi',
        'tipe',
        'deskripsi'
    ];

    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'organisasi_id', 'id');
    }
    
}

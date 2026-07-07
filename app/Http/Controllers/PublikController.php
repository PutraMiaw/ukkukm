<?php

namespace App\Http\Controllers;

use App\Models\Organisasi;
use App\Models\Kegiatan;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;

class PublikController extends Controller
{
    // 1. Menampilkan Dashboard Umum (Kumpulan Card UKK/UKM)
    public function dashboardUmum()
    {
        $daftarOrganisasi = Organisasi::withCount('kegiatan')->get();
        return view('umum.dashboard', compact('daftarOrganisasi'));
    }

    // 2. Menampilkan Detail UKK/UKM tertentu berdasarkan ID
    public function detailOrganisasi($id)
    {
        $organisasi = Organisasi::findOrFail($id);

        // Ambil agenda kegiatan resmi milik organisasi ini
        $daftarKegiatan = Kegiatan::where('organisasi_id', $id)
            ->orderBy('waktu_mulai', 'desc')
            ->take(5) // Batasi 5 kegiatan terakhir
            ->get();

        // Ambil album foto dokumentasi dari tabel dokumentasi yang baru kita buat
        $galeriFoto = Dokumentasi::where('organisasi_id', $id)
            ->orderBy('created_at', 'desc')
            ->take(8) // Ambil 8 foto terbaru untuk feed galeri
            ->get();

        return view('umum.detail_organisasi', compact('organisasi', 'daftarKegiatan', 'galeriFoto'));
    }
}

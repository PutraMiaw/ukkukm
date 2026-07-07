<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Absensi;
use App\Models\RiwayatPoin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    // 1. Menampilkan Buku Saku Poin & Riwayat Absen Mahasiswa
    // 1. Menampilkan Halaman Ringkasan Anggota, Scanner, dan Galeri Momen Terkait
    // 1. Menampilkan Halaman Ringkasan Anggota, Scanner, dan Galeri Terbuka
    public function indeks()
    {
        $user = Auth::user();

        // A. Ambil riwayat kehadiran mahasiswa bersangkutan
        $riwayatHadir = Absensi::with('kegiatan.organisasi')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // B. Akumulasi Poin Keaktifan dari suntikan manual yang disetujui BAAK
        $poinManual = RiwayatPoin::where('user_id', $user->id)
            ->where('status', 'DISETUJUI')
            ->sum('jumlah_poin');

        // C. Akumulasi Poin Otomatis dari kehadiran scanner kegiatan
        $poinAbsensi = Absensi::where('user_id', $user->id)
            ->whereHas('kegiatan')
            ->get()
            ->sum(function ($absensi) {
                return $absensi->kegiatan->poin ?? 0;
            });

        $totalPoin = $poinManual + $poinAbsensi;

        /*
        |--------------------------------------------------------------------------
        | FIX PERBAIKAN: MENAMPILKAN SELURUH GALERI FOTO ORGANISASI ANGGOTA
        |--------------------------------------------------------------------------
        */
        // Ambil ID organisasi tempat mahasiswa ini terdaftar (lewat relasi keanggotaannya)
        // Kita gunakan kueri ke model AnggotaOrganisasi atau PeranOrganisasi yang kamu pakai
        $keanggotaan = \App\Models\AnggotaOrganisasi::where('user_id', $user->id)->first();
        $organisasiId = $keanggotaan ? $keanggotaan->organisasi_id : null;

        // Tarik semua foto tanpa memandang apakah anggota tersebut ikut hadir atau tidak
        $galeriMomenSaya = \App\Models\Dokumentasi::where('organisasi_id', $organisasiId)
            ->with('kegiatan')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('anggota.dashboard', compact('riwayatHadir', 'totalPoin', 'galeriMomenSaya'));
    }

    // 2. Memproses String Token Hasil Tangkapan Kamera Scan QR (AJAX Endpoint)
    public function scanQR(Request $request)
    {
        $user = Auth::user();
        $tokenSkaner = $request->input('qr_token');

        $kegiatan = Kegiatan::where('qr_token', $tokenSkaner)->first();
        if (!$kegiatan) {
            return response()->json(['status' => 'error', 'message' => 'Kode QR kedaluwarsa atau tidak dikenali sistem!'], 404);
        }

        $sudahAbsen = Absensi::where('kegiatan_id', $kegiatan->id)->where('user_id', $user->id)->exists();
        if ($sudahAbsen) {
            return response()->json(['status' => 'error', 'message' => 'Anda sudah melakukan presensi di agenda ini sebelumnya.'], 400);
        }

        if ($kegiatan->visibilitas === 'Privat') {
            $cekKeanggotaan = \App\Models\AnggotaOrganisasi::where('user_id', $user->id)
                ->where('organisasi_id', $kegiatan->organisasi_id)
                ->exists();

            if (!$cekKeanggotaan) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses Ditolak! Kegiatan ini bersifat Privat khusus internal anggota mereka.'
                ], 403);
            }
        }

        Absensi::create([
            'kegiatan_id' => $kegiatan->id,
            'user_id' => $user->id,
            'waktu_presensi' => now(),
            'status_kehadiran' => 'Hadir'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Presensi berhasil! Poin otomatis agenda seberat +' . $kegiatan->poin . ' masuk ke Buku Saku.'
        ], 200);
    }
}

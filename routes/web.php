<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\ProposalController;
use App\Http\Controllers\Anggota\AbsensiController;
use App\Http\Controllers\Pengurus\KegiatanController;
use App\Http\Controllers\PublikController;

/*
|--------------------------------------------------------------------------
| 1. RUTE PENGUNJUNG / GUEST (Belum Login)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('beranda');
    })->name('beranda');

    Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'prosesLogin']);
    Route::get('/daftar', [AuthController::class, 'tampilDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'prosesDaftar']);

// 💡 Rute Dashboard Umum (Halaman Awal)
Route::get('/', [PublikController::class, 'dashboardUmum'])->name('umum.dashboard');

// 💡 Rute Detail UKK/UKM Spesifik (Menggunakan ID/Slug)
Route::get('/organisasi/{id}', [PublikController::class, 'detailOrganisasi'])->name('umum.organisasi.detail');
});

/*
|--------------------------------------------------------------------------
| 2. RUTE PROTEKSI UTAMA / AUTH (Wajib Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Proses Keluar Sistem
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pusat Pengalihan Peran (Menghilangkan error hasRole)
    Route::get('/dashboard', [DashboardController::class, 'indeks'])->name('dashboard');

    // 💡 RUTE PROFIL GLOBAL (Bisa diakses oleh URL http://127.0.0.1:8000/profil/edit)
    Route::get('/profil/edit', [DashboardController::class, 'editProfil'])->name('profil.edit');
    Route::post('/profil/update', [DashboardController::class, 'updateProfil'])->name('profil.update');

    /* --- Grup Aktor: ADMIN BAAK --- */
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [ProposalController::class, 'indeks'])->name('dashboard');
        Route::post('/proposal/{id}/validasi', [ProposalController::class, 'validasi'])->name('proposal.validasi');
        Route::post('/rekap-poin/{id}/verifikasi-manual', [ProposalController::class, 'verifikasiPoinManual'])->name('poin-manual.validasi');
        Route::get('/rekap-poin', [ProposalController::class, 'rekapPoin'])->name('rekap-poin');
    });

    /* --- Grup Aktor: PENGURUS UKM/UKK --- */
    Route::prefix('pengurus')->name('pengurus.')->group(function () {
        Route::get('/dashboard', [KegiatanController::class, 'indeks'])->name('dashboard');

        // 💡 PERBAIKAN DI SINI: Pastikan tidak memanggil KegiatanController::class, 'index' yang tidak ada.
        // Kita langsung return view kegiatan secara inline atau arahkan ke fungsi yang tepat.
        Route::get('/kegiatan', function () {
            $user = Auth::user();
            $organisasiId = $user->peranOrganisasi->organisasi_id;
            $namaOrganisasi = $user->peranOrganisasi->organisasi->nama_organisasi;

            $daftarKegiatan = \App\Models\Kegiatan::where('organisasi_id', $organisasiId)->orderBy('waktu_mulai', 'desc')->get();
            $punyaProposalDisetujui = \App\Models\Proposal::where('organisasi_id', $organisasiId)->where('status', 'DISETUJUI')->exists();

            return view('pengurus.kegiatan', compact('namaOrganisasi', 'daftarKegiatan', 'punyaProposalDisetujui'));
        })->name('kegiatan.index');

        Route::get('/scanner-absensi', function () {
            $user = Auth::user();
            $organisasiId = $user->peranOrganisasi->organisasi_id;

            $daftarKegiatan = \App\Models\Kegiatan::where('organisasi_id', $organisasiId)->orderBy('waktu_mulai', 'desc')->get();

            return view('pengurus.scanner', compact('daftarKegiatan'));
        })->name('scanner');

        Route::get('/proposal', function () {
            $user = Auth::user();
            $organisasiId = $user->peranOrganisasi->organisasi_id;

            // Ambil seluruh riwayat proposal milik organisasi pengurus tersebut
            $daftarProposal = \App\Models\Proposal::where('organisasi_id', $organisasiId)
                ->orderBy('created_at', 'desc')
                ->get();

            return view('pengurus.proposal', compact('daftarProposal'));
        })->name('proposal.index');

        Route::get('/anggota', function (Illuminate\Http\Request $request) {
            $user = Auth::user();
            $organisasiId = $user->peranOrganisasi->organisasi_id;
            $namaOrganisasi = $user->peranOrganisasi->organisasi->nama_organisasi;

            $kataKunci = $request->input('cari');

            // Ambil data dari tabel AnggotaOrganisasi yang terhubung ke User milik organisasi ini
            $daftarAnggota = \App\Models\AnggotaOrganisasi::where('organisasi_id', $organisasiId)
                ->when($kataKunci, function ($query) use ($kataKunci) {
                    return $query->whereHas('user', function ($q) use ($kataKunci) {
                        $q->where('nama', 'like', '%' . $kataKunci . '%')
                            ->orWhere('nim', 'like', '%' . $kataKunci . '%');
                    });
                })
                ->with('user')
                ->get();

            return view('pengurus.anggota', compact('namaOrganisasi', 'daftarAnggota', 'kataKunci'));
        })->name('anggota.index');

        Route::get('/dokumentasi', [KegiatanController::class, 'galeriIndeks'])->name('dokumentasi.index');
        Route::post('/dokumentasi/unggah', [KegiatanController::class, 'unggahDokumentasi'])->name('dokumentasi.unggah');

        Route::post('/kegiatan/simpan', [KegiatanController::class, 'simpan'])->name('kegiatan.simpan');
        Route::post('/proposal/unggah', [KegiatanController::class, 'unggahProposal'])->name('proposal.unggah');
        Route::get('/kelola-poin', [KegiatanController::class, 'kelolaPoin'])->name('kelola-poin');
        Route::post('/simpan-poin-manual', [KegiatanController::class, 'simpanPoinManual'])->name('simpan-poin-manual');
    });

    /* --- Grup Aktor: ANGGOTA / MAHASISWA --- */
    Route::prefix('anggota')->name('anggota.')->group(function () {
        Route::get('/dashboard', [AbsensiController::class, 'indeks'])->name('dashboard');
        Route::post('/scan-qr', [AbsensiController::class, 'scanQR'])->name('scan-qr');
    });
});

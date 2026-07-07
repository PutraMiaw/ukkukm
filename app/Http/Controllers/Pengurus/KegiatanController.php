<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Proposal;
use App\Models\User;
use App\Models\RiwayatPoin;
use App\Models\Absensi;
use App\Models\AnggotaOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class KegiatanController extends Controller
{
    // 1. Menampilkan Dashboard Utama Pengurus (Statistik Real-time, Kegiatan & Proposal)
    public function indeks()
    {
        $user = Auth::user();
        $organisasiId = $user->peranOrganisasi->organisasi_id;
        $namaOrganisasi = $user->peranOrganisasi->organisasi->nama_organisasi;

        // Query Eksisting untuk Tabel Utama
        $daftarKegiatan = Kegiatan::where('organisasi_id', $organisasiId)
            ->withCount('absensi')
            ->orderBy('waktu_mulai', 'desc')
            ->take(5)
            ->get();

        $daftarProposal = Proposal::where('organisasi_id', $organisasiId)->orderBy('created_at', 'desc')->get();
        $punyaProposalDisetujui = Proposal::where('organisasi_id', $organisasiId)->where('status', 'DISETUJUI')->exists();

        /*
        |--------------------------------------------------------------------------
        | DATA AGREGASI REAL-TIME UNTUK WIDGET DASHBOARD
        |--------------------------------------------------------------------------
        */
        // A. Hitung total anggota yang berstatus 'Aktif' di organisasi ini
        $totalAnggota = AnggotaOrganisasi::where('organisasi_id', $organisasiId)
            ->where('status_keanggotaan', 'Aktif')
            ->count();

        // B. Hitung jumlah kegiatan di bulan berjalan berdasarkan kolom 'waktu_mulai'
        $totalKegiatanBulanIni = Kegiatan::where('organisasi_id', $organisasiId)
            ->whereMonth('waktu_mulai', now()->month)
            ->whereYear('waktu_mulai', now()->year)
            ->count();

        // C. Hitung berkas proposal milik organisasi ini yang masih berstatus PENDING
        $totalProposalPending = Proposal::where('organisasi_id', $organisasiId)
            ->where('status', 'PENDING')
            ->count();

        // D. Ambil 1 berkas proposal paling baru untuk widget status ringkas
        $proposalTerbaru = Proposal::where('organisasi_id', $organisasiId)
            ->orderBy('created_at', 'desc')
            ->first();

        // 💡 FIXED: Sudah dibersihkan dari typo kurung dobel
        return view('pengurus.dashboard', compact(
            'namaOrganisasi',
            'daftarKegiatan',
            'daftarProposal',
            'punyaProposalDisetujui',
            'totalAnggota',
            'totalKegiatanBulanIni',
            'totalProposalPending',
            'proposalTerbaru'
        ));
    }

    // 2. Memproses Unggah Berkas PDF Proposal ke BAAK
    public function unggahProposal(Request $request)
    {
        // Validasi kiriman data dari formulir Blade (input name: judul & berkas)
        $request->validate([
            'judul'  => 'required|string|max:255',
            'berkas' => 'required|file|mimes:pdf|max:2048',
        ]);

        $user = Auth::user();
        $organisasiId = $user->peranOrganisasi->organisasi_id;

        $file = $request->file('berkas');
        $namaFileUnik = time() . '_' . Str::slug($request->judul) . '.' . $file->getClientOriginalExtension();

        // Simpan file fisik ke folder public/uploads/proposal
        $file->move(public_path('uploads/proposal'), $namaFileUnik);

        Proposal::create([
            'organisasi_id'  => $organisasiId,
            'judul_kegiatan' => $request->judul,
            'file_pdf'       => $namaFileUnik,
            'status'         => 'PENDING'
        ]);

        return redirect()->back()->with('sukses', 'Proposal kegiatan berhasil diajukan ke BAAK!');
    }

    // 3. Memproses Pembuatan Kegiatan Baru dengan Bobot Poin Awal (Otomatis)
    public function simpan(Request $request)
    {
        $user = Auth::user();
        $organisasiId = $user->peranOrganisasi->organisasi_id;

        $cekValidasi = Proposal::where('organisasi_id', $organisasiId)->where('status', 'DISETUJUI')->exists();
        if (!$cekValidasi) {
            return redirect()->back()->with('error_blokir', 'Akses Ditolak! Anda wajib memiliki proposal berstatus DISETUJUI oleh BAAK.');
        }

        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tempat'        => 'required|string|max:255',
            'poin'          => 'required|integer|min:0',
            'waktu_mulai'   => 'required|date',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
            'visibilitas'   => 'required|in:Publik,Privat',
            'deskripsi'     => 'nullable|string',
        ]);

        $tokenAcak = 'EVT-' . strtoupper(Str::random(8));

        Kegiatan::create([
            'organisasi_id' => $organisasiId,
            'nama_kegiatan' => $request->nama_kegiatan,
            'deskripsi'     => $request->deskripsi,
            'tempat'        => $request->tempat,
            'poin'          => $request->poin,
            'waktu_mulai'   => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'visibilitas'   => $request->visibilitas,
            'qr_token'      => $tokenAcak,
        ]);

        return redirect()->back()->with('sukses', 'Kegiatan baru berhasil dibuat beserta kode QR!');
    }

    // 4. Menampilkan Halaman Kelola Poin Manual & Pencarian Mahasiswa
    public function kelolaPoin(Request $request)
    {
        $user = Auth::user();
        $namaOrganisasi = $user->peranOrganisasi->organisasi->nama_organisasi;

        $kataKunci = $request->input('cari');

        $daftarMahasiswa = User::whereNotNull('nim')
            ->when($kataKunci, function ($query) use ($kataKunci) {
                return $query->where('nama', 'like', '%' . $kataKunci . '%')
                    ->orWhere('nim', 'like', '%' . $kataKunci . '%');
            })
            ->get();

        foreach ($daftarMahasiswa as $mhs) {
            $mhs->total_poin = RiwayatPoin::where('user_id', $mhs->id)
                ->where('status', 'DISETUJUI')
                ->sum('jumlah_poin');
        }

        // 💡 FIXED: Sudah dibersihkan dari typo kurung dobel
        return view('pengurus.kelola_poin', compact('namaOrganisasi', 'daftarMahasiswa', 'kataKunci'));
    }

    // 5. Mengajukan Suntikan Poin Manual (Status PENDING Menunggu Validasi BAAK)
    public function simpanPoinManual(Request $request)
    {
        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'nama_kegiatan' => 'required|string|max:255',
            'jumlah_poin'   => 'required|integer|min:0',
            'keterangan'    => 'required|string|max:255',
        ]);

        $user = Auth::user();

        RiwayatPoin::create([
            'user_id'       => $request->user_id,
            'organisasi_id' => $user->peranOrganisasi->organisasi_id,
            'tanggal'       => now(),
            'nama_kegiatan' => $request->nama_kegiatan,
            'jumlah_poin'   => $request->jumlah_poin,
            'keterangan'    => $request->keterangan,
            'status'        => 'PENDING'
        ]);

        return redirect()->back()->with('sukses', 'Klaim poin manual berhasil diajukan! Menunggu verifikasi dari pihak BAAK.');
    }

    // 6. Menampilkan Halaman Dokumentasi Galeri Pengurus
    public function galeriIndeks()
    {
        $user = Auth::user();
        $organisasiId = $user->peranOrganisasi->organisasi_id;

        // Ambil daftar kegiatan milik organisasi ini untuk dipasangkan ke pilihan dropdown form
        $daftarKegiatan = Kegiatan::where('organisasi_id', $organisasiId)->orderBy('waktu_mulai', 'desc')->get();

        // Ambil semua foto galeri yang sudah diunggah oleh organisasi ini
        $galeriFoto = \App\Models\Dokumentasi::where('organisasi_id', $organisasiId)
            ->with('kegiatan')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pengurus.dokumentasi', compact('daftarKegiatan', 'galeriFoto'));
    }

    // 7. Memproses Unggah Foto Galeri Dokumentasi Baru
    public function unggahDokumentasi(Request $request)
    {
        $request->validate([
            'kegiatan_id'     => 'nullable|exists:kegiatan,id',
            'keterangan_foto' => 'required|string|max:255',
            'foto'            => 'required|image|mimes:jpeg,png,jpg|max:3072', // Maksimal gambar 3MB
        ]);

        $user = Auth::user();
        $organisasiId = $user->peranOrganisasi->organisasi_id;

        $file = $request->file('foto');
        $namaFotoUnik = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

        // Simpan file fisik gambar ke folder public/uploads/galeri
        $file->move(public_path('uploads/galeri'), $namaFotoUnik);

        \App\Models\Dokumentasi::create([
            'organisasi_id'   => $organisasiId,
            'kegiatan_id'     => $request->kegiatan_id,
            'foto'            => $namaFotoUnik,
            'keterangan_foto' => $request->keterangan_foto,
        ]);

        return redirect()->back()->with('sukses', 'Foto dokumentasi berhasil diabadikan ke dalam galeri sistem!');
    }
}

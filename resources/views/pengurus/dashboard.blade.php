@extends('layouts.dashboard')

@section('title', 'Dashboard Pengurus - SIM UKK UKM')

@section('content')
<div class="row g-4">
    <!-- JUDUL DASHBOARD DINAMIS -->
    <div class="col-12">
        <h4 class="fw-bold text-dark m-0">RINGKASAN STATISTIK ORGANISASI</h4>
        <p class="text-muted small">Selamat datang kembali, Pengurus <strong>{{ $namaOrganisasi }}</strong>. Berikut adalah ikhtisar sistem hari ini.</p>
    </div>

    <!-- 📊 BARIS KARTU STATISTIK REAL-TIME -->
    <!-- 1. Total Anggota Aktif -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 small text-uppercase fw-bold">Total Anggota Aktif</h6>
                        <h2 class="fw-bold m-0 display-6">{{ $totalAnggota }}</h2>
                    </div>
                    <span class="fs-1">👥</span>
                </div>
                <div class="mt-3 pt-2 border-top border-white-50">
                    <a href="#" class="text-white small text-decoration-none fw-semibold">Lihat Detail Anggota →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Kegiatan Bulan Ini -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 small text-uppercase fw-bold">Kegiatan Bulan Ini</h6>
                        <h2 class="fw-bold m-0 display-6">{{ $totalKegiatanBulanIni }}</h2>
                    </div>
                    <span class="fs-1">📅</span>
                </div>
                <div class="mt-3 pt-2 border-top border-white-50">
                    <a href="#" class="text-white small text-decoration-none fw-semibold">Kelola Jadwal →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Antrean Validasi Proposal -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-dark-50 small text-uppercase fw-bold">Proposal Pending</h6>
                        <h2 class="fw-bold m-0 display-6">{{ $totalProposalPending }}</h2>
                    </div>
                    <span class="fs-1">📄</span>
                </div>
                <div class="mt-3 pt-2 border-top border-dark-50">
                    <a href="#" class="text-dark small text-decoration-none fw-semibold">Pantau Status Berkas →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 🕒 BARIS KEDUA: REKAP DATA DINAMIS -->
    <!-- 1. Rekap Absensi Kegiatan Terbaru -->
    <div class="col-md-7">
        <!-- 📋 REKAP ABSENSI KEGIATAN TERBARU (Sesuai Kotak Kanan Figma) -->
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-dark">📋 Rekap Absensi Kegiatan Terbaru</h6>
                <span class="badge bg-light text-secondary border">Real-time</span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <!-- 🛠️ UBAH BAGIAN INI: Menggunakan $daftarKegiatan hasil olahan hitung relasi -->
                    @forelse($daftarKegiatan as $kegiatan)
                        <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1 fw-bold text-dark">{{ $kegiatan->nama_kegiatan }}</h6>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($kegiatan->waktu_mulai)->translatedFormat('d M Y') }} 
                                    | <span class="text-success fw-semibold">{{ $kegiatan->absensis_count ?? 0 }} Mahasiswa Hadir</span>
                                </small>
                            </div>
                            <a href="#" class="btn btn-sm btn-light border fw-bold px-3">Lihat</a>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">Belum ada rekap absensi kegiatan terdaftar.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Pengajuan Berkas Proposal Terakhir -->
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">⏳ Status Pengajuan Berkas Terbaru</h6>
            </div>
            <div class="card-body">
                @if($proposalTerbaru)
                    <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center">
                            <span class="fs-3 me-3">📕</span>
                            <div>
                                <h6 class="mb-1 fw-bold text-dark small text-truncate" style="max-width: 150px;">
                                    {{ $proposalTerbaru->judul_kegiatan }}
                                </h6>
                                <span class="badge 
                                    {{ $proposalTerbaru->status === 'DISETUJUI' ? 'bg-success text-white' : ($proposalTerbaru->status === 'DITOLAK' ? 'bg-danger text-white' : 'bg-warning text-dark') }} 
                                    px-2 py-1 rounded-pill fw-bold" style="font-size: 10px;">
                                    {{ $proposalTerbaru->status }}
                                </span>
                            </div>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-secondary py-1 px-2 fw-bold" style="font-size: 12px;">Review</a>
                    </div>
                @else
                    <div class="text-center py-4 text-muted small">Tidak ada riwayat pengajuan proposal.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
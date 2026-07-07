@extends('layouts.dashboard')

@section('title', 'Dashboard Anggota - SIM UKK UKM')

@section('content')
<div class="row g-4">
    <!-- HEADER HALAMAN (Mengikuti Gaya Pengurus) -->
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold text-dark m-0">PANEL MAHASISWA / ANGGOTA</h4>
            <p class="text-muted small mb-0">Pantau akumulasi capaian poin keaktifan dan lakukan presensi kehadiran kegiatan secara instan.</p>
        </div>
        <!-- Menampilkan Nama Mahasiswa secara Elegan -->
        <div class="text-end d-none d-sm-block">
            <span class="fw-bold text-dark d-block">{{ Auth::user()->nama }}</span>
            <small class="text-muted text-uppercase fw-semibold" style="font-size: 11px;">NIM. {{ Auth::user()->nim }}</small>
        </div>
    </div>

    <!-- NOTIFIKASI SYSTEM -->
    <div class="col-12">
        @if(session('sukses'))
            <div class="alert alert-success alert-dismissible fade show small py-2" role="alert">
                ✅ {{ session('sukses') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 0.75rem 1rem;"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show small py-2" role="alert">
                ❌ {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 0.75rem 1rem;"></button>
            </div>
        @endif
    </div>

    <!-- WIDGET STATISTIK / RINGKASAN (Mengikuti Gaya Grid Pengurus) -->
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="bg-primary-subtle text-primary rounded p-3 me-3 fs-4">🏆</div>
                <div>
                    <h6 class="text-muted small mb-1 fw-bold">TOTAL POIN SAYA</h6>
                    <h4 class="fw-bold text-dark m-0">{{ $totalPoin ?? 0 }} <span class="fs-6 fw-normal text-muted">Poin</span></h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="bg-success-subtle text-success rounded p-3 me-3 fs-4">✅</div>
                <div>
                    <h6 class="text-muted small mb-1 fw-bold">KEGIATAN DIIKUTI</h6>
                    <h4 class="fw-bold text-dark m-0">{{ $riwayatHadir->count() }} <span class="fs-6 fw-normal text-muted">Acara</span></h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-3 d-flex align-items-center">
                <div class="bg-info-subtle text-info rounded p-3 me-3 fs-4">📌</div>
                <div>
                    <h6 class="text-muted small mb-1 fw-bold">STATUS MAHASISWA</h6>
                    <h4 class="fw-bold text-dark m-0 fs-5 text-uppercase">Aktif Kuliah</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- REKAYASA LAYOUT 2 KOLOM (Kiri Form Scanner, Kanan Tabel Riwayat) -->
    <!-- SISI KIRI: PEMINDAI QR CODE -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">📷 Pindai QR Code</h6>
            </div>
            <div class="card-body text-center">
                <p class="text-muted small mb-3">Izinkan akses kamera browser HP, lalu bidik QR Code dari proyektor Pengurus UKM/UKK.</p>
                
                <!-- Kotak Kamera Scanner Elegan -->
                <div id="reader" class="mx-auto border rounded bg-light overflow-hidden" style="max-width: 100%; width: 100%;"></div>
                
                <!-- Form Submit Otomatis -->
                <form id="form-scan" action="{{ route('anggota.scan-qr') }}" method="POST" class="d-none">
                    @csrf
                    <input type="hidden" name="qr_token" id="qr_token_input">
                </form>
            </div>
        </div>
    </div>

    <!-- SISI KANAN: TABEL RIWAYAT KEHADIRAN (Sama Persis dengan Style Tabel Pengurus) -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">📜 Riwayat Presensi & Log Aktivitas</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" class="ps-4 py-3" width="60">No</th>
                                <th scope="col" class="py-3">Nama Agenda / Kegiatan</th>
                                <th scope="col" class="py-3" width="180">Waktu Presensi</th>
                                <th scope="col" class="pe-4 py-3 text-center" width="120">Perolehan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatHadir as $index => $absensi)
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">{{ $index + 1 }}</td>
                                    <td class="fw-bold text-dark">{{ $absensi->kegiatan->nama_kegiatan ?? '-' }}</td>
                                    <td class="text-muted small">
                                        {{ \Carbon\Carbon::parse($absensi->created_at)->translatedFormat('d M Y | H:i') }} WIB
                                    </td>
                                    <td class="pe-4 text-center">
                                        <span class="badge bg-success-subtle text-success border border-success px-2 py-1 fw-bold rounded">
                                            +{{ $absensi->kegiatan->poin ?? 0 }} POIN
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <span class="fs-2 mb-2 d-block">📂</span>
                                        Belum ada riwayat kehadiran kegiatan terdeteksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-12 mt-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-0">
            <h6 class="m-0 fw-bold text-dark">📸 Kilas Balik Momen Kegiatan Saya</h6>
            <p class="text-muted small mb-0">Kumpulan dokumentasi visual dari rentetan agenda kegiatan yang telah Anda ikuti dan sukseskan.</p>
        </div>
        <div class="card-body">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-3">
                @forelse($galeriMomenSaya as $momen)
                    <div class="col">
                        <div class="card h-100 border border-light shadow-sm overflow-hidden" style="border-radius: 8px;">
                            <img src="{{ asset('uploads/galeri/' . $momen->foto) }}" class="card-img-top" alt="Momen Acara" style="height: 140px; object-fit: cover;">
                            <div class="card-body p-2">
                                <small class="text-primary fw-bold d-block mb-1" style="font-size: 11px;">
                                    🎯 {{ $momen->kegiatan->nama_kegiatan ?? 'Agenda' }}
                                </small>
                                <p class="card-text text-dark small italic mb-0" style="font-size: 13px; line-height: 1.4;">
                                    "{{ $momen->keterangan_foto }}"
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4 text-muted">
                        <span class="fs-4 mb-2 d-block">🖼️</span>
                        <small>Belum ada dokumentasi visual yang dibagikan oleh pengurus organisasi Anda.</small>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- SCRIPTS: Memuat CDN Html5-Qrcode -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let lastResult = null;

        function onScanSuccess(decodedText, decodedResult) {
            if (decodedText !== lastResult) {
                lastResult = decodedText;
                document.getElementById('qr_token_input').value = decodedText;
                document.getElementById('form-scan').submit();
                html5QrcodeScanner.clear();
            }
        }

        function onScanFailure(error) {
            // Silently skip scan noises
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", 
            { 
                fps: 15, // Ditingkatkan ke 15 FPS agar scan lebih responsif di HP
                qrbox: { width: 220, height: 220 },
                rememberLastUsedCamera: true
            },
            /* verbose= */ false
        );
        
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    });
</script>
@endsection
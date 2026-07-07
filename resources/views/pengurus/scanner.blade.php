@extends('layouts.dashboard')

@section('title', 'Tampilkan QR Absensi - SIM UKK UKM')

@section('content')
<div class="row g-4">
    <!-- HEADER -->
    <div class="col-12">
        <h4 class="fw-bold text-dark m-0">TAMPILKAN KODE QR ABSENSI</h4>
        <p class="text-muted small">Pilih kegiatan aktif untuk memunculkan kode QR di layar agar dapat dipindai oleh para anggota.</p>
    </div>

    <!-- SISI KIRI: FORM PILIH KEGIATAN -->
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">📋 Pilih Agenda Kegiatan</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Daftar Kegiatan Aktif:</label>
                    <select id="pilih-kegiatan" class="form-select">
                        <option value="" data-token="">-- Pilih Kegiatan --</option>
                        @foreach($daftarKegiatan as $kegiatan)
                            <option value="{{ $kegiatan->nama_kegiatan }}" data-token="{{ $kegiatan->qr_token }}" data-tempat="{{ $kegiatan->tempat }}">
                                {{ $kegiatan->nama_kegiatan }} ({{ $kegiatan->qr_token }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="p-3 border rounded-3 bg-light d-none" id="detail-kegiatan">
                    <small class="text-muted d-block mb-1">Detail Lokasi:</small>
                    <strong class="text-dark d-block mb-2" id="lokasi-kegiatan">-</strong>
                    <small class="text-muted d-block mb-1">Token String Absensi:</small>
                    <code class="text-danger fw-bold fs-6" id="text-token">-</code>
                </div>
            </div>
        </div>
    </div>

    <!-- SISI KANAN: PAPAN QR CODE UNTUK DI-SCAN MAHASISWA -->
    <div class="col-md-7">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-header bg-white py-3 border-0 text-start">
                <h6 class="m-0 fw-bold text-dark">🔲 Proyektor Kode QR</h6>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-5">
                
                <!-- Placeholder Sebelum Kegiatan Dipilih -->
                <div id="qr-placeholder" class="py-5 text-muted small">
                    <span class="fs-1 d-block mb-2">📲</span>
                    Silakan pilih kegiatan di sebelah kiri untuk menampilkan kode QR absensi.
                </div>

                <!-- Wadah Render Gambar QR (Otomatis Diisi oleh Javascript) -->
                <div id="qrcode" class="bg-white p-3 border rounded shadow-sm d-none"></div>

                <!-- Judul Kegiatan yang Sedang Ditampilkan -->
                <h5 class="fw-bold text-dark mt-4 mb-1 d-none" id="display-judul">-</h5>
                <span class="badge bg-success-subtle text-success border border-success px-3 py-1 rounded-pill fw-bold d-none" id="display-badge">
                    SIAP DI-SCAN ANGGOTA
                </span>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Pustaka QRCode.js via CDN Kebutuhan Render Instan -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const pilihKegiatan = document.getElementById('pilih-kegiatan');
    const qrPlaceholder = document.getElementById('qr-placeholder');
    const qrCodeDiv = document.getElementById('qrcode');
    
    const detailKegiatan = document.getElementById('detail-kegiatan');
    const lokasiKegiatan = document.getElementById('lokasi-kegiatan');
    const textToken = document.getElementById('text-token');
    
    const displayJudul = document.getElementById('display-judul');
    const displayBadge = document.getElementById('display-badge');

    // Inisialisasi variabel penampung objek QR
    let qrcodeInstance = null;

    pilihKegiatan.addEventListener('change', function() {
        const opsiTerpilih = this.options[this.selectedIndex];
        const namaKegiatan = this.value;
        const tokenAbsensi = opsiTerpilih.getAttribute('data-token');
        const tempatKegiatan = opsiTerpilih.getAttribute('data-tempat');

        // Jika user mengosongkan pilihan
        if (!namaKegiatan) {
            qrPlaceholder.classList.remove('d-none');
            qrCodeDiv.classList.add('d-none');
            detailKegiatan.classList.add('d-none');
            displayJudul.classList.add('d-none');
            displayBadge.classList.add('d-none');
            return;
        }

        // Tampilkan elemen-elemen dashboard proyektor
        qrPlaceholder.classList.add('d-none');
        qrCodeDiv.classList.remove('d-none');
        detailKegiatan.classList.remove('d-none');
        displayJudul.classList.remove('d-none');
        displayBadge.classList.remove('d-none');

        // Isi detail teks kegiatan
        lokasiKegiatan.innerText = "📍 " + tempatKegiatan;
        textToken.innerText = tokenAbsensi;
        displayJudul.innerText = namaKegiatan;

        // Bersihkan QR Code lama jika ada sebelumnya
        qrCodeDiv.innerHTML = "";

        // Bersandarkan token, render gambar QR Code Baru secara real-time
        qrcodeInstance = new QRCode(qrCodeDiv, {
            text: tokenAbsensi,
            width: 280,
            height: 280,
            colorDark : "#000000",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.H
        });
    });
</script>
@endsection
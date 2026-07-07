<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil {{ $organisasi->nama_organisasi }} - SIM UKK UKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-4">
        <a href="{{ route('umum.dashboard') }}" class="btn btn-sm btn-light border fw-bold px-3 mb-4">← Kembali ke Beranda Utama</a>
        
        <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border border-light">
            <div class="container-fluid py-2">
                <span class="badge bg-success-subtle text-success border border-success px-2 py-1 mb-3">Profil Terverifikasi BAAK</span>
                <h1 class="display-5 fw-bold text-dark">{{ $organisasi->nama_organisasi }}</h1>
                <p class="col-md-10 fs-6 text-muted style-description mt-3" style="line-height: 1.6;">
                    {{ $organisasi->deskripsi ?? 'Pengurus belum melengkapi deskripsi profil mendalam untuk organisasi ini.' }}
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="m-0 fw-bold text-dark">📅 Agenda Kegiatan Terkini</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse($daftarKegiatan as $keg)
                                <div class="list-group-item p-3">
                                    <span class="badge bg-primary-subtle text-primary float-end" style="font-size: 11px;">+{{ $keg->poin }} Poin</span>
                                    <h6 class="fw-bold mb-1 text-dark">{{ $keg->nama_kegiatan }}</h6>
                                    <small class="text-muted d-block mb-1">📍 {{ $keg->tempat }}</small>
                                    <small class="text-muted" style="font-size: 11px;">
                                        🕒 {{ \Carbon\Carbon::parse($keg->waktu_mulai)->translatedFormat('d M Y, H:i') }} WIB
                                    </small>
                                </div>
                            @empty
                                <div class="p-4 text-center text-muted small">Belum ada agenda kegiatan resmi yang dirilis.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="m-0 fw-bold text-dark">🖼️ Galeri Aktivitas & Keseruan Momen</h6>
                    </div>
                    <div class="card-body">
                        <div class="row row-cols-1 row-cols-sm-2 g-3">
                            @forelse($galeriFoto as $foto)
                                <div class="col">
                                    <div class="card h-100 border-light shadow-sm overflow-hidden">
                                        <img src="{{ asset('uploads/galeri/' . $foto->foto) }}" class="card-img-top" alt="Momen" style="height: 150px; object-fit: cover;">
                                        <div class="card-body p-2">
                                            <p class="card-text text-dark small mb-0" style="font-size: 12px; line-height: 1.4;">
                                                "{{ $foto->keterangan_foto }}"
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-5 text-muted small">
                                    📸 Belum ada foto keseruan dokumentasi yang dipublikasikan oleh pengurus.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
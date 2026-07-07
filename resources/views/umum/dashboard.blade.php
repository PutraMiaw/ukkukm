<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Utama - SIM UKK UKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { bg-color: #f8f9fa; }
        .card-ukm { transition: transform 0.2s; cursor: pointer; border: none; }
        .card-ukm:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🌐 SIM UKK UKM</a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm fw-bold px-3">Masuk Sistem</a>
        </div>
    </nav>

    <div class="bg-white py-5 text-center border-bottom mb-5">
        <div class="container py-3">
            <h1 class="fw-bold text-dark">Eksplorasi Organisasi Mahasiswa</h1>
            <p class="text-muted col-md-8 mx-auto">Temukan wadah kreativitas, minat, bakat, dan asah soft-skill kepemimpinanmu melalui rentetan Unit Kegiatan Komunitas (UKK) & Unit Kegiatan Mahasiswa (UKM) Politeknik Gajah Tunggal.</p>
        </div>
    </div>

    <div class="container mb-5">
        <h4 class="fw-bold mb-4 text-dark text-center text-sm-start">🏛️ Daftar UKK & UKM Tersedia</h4>
        <div class="row g-4">
            @forelse($daftarOrganisasi as $org)
                <div class="col-md-4 col-sm-6">
                    <div class="card card-ukm h-100 shadow-sm">
                        <div class="card-body d-flex flex-column p-4">
                            <span class="badge bg-primary-subtle text-primary border border-primary px-2 py-1 align-self-start mb-3" style="font-size: 11px;">
                                {{ $org->tipe_organisasi ?? 'UKM' }}
                            </span>
                            <h5 class="fw-bold text-dark mb-2">{{ $org->nama_organisasi }}</h5>
                            <p class="text-muted small flex-grow-1" style="line-height: 1.5;">
                                {{ Str::limit($org->deskripsi ?? 'Belum ada deskripsi profil resmi yang ditambahkan oleh pengurus.', 110) }}
                            </p>
                            <hr class="text-muted my-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted fw-semibold">📋 {{ $org->kegiatan_count }} Agenda</small>
                                <a href="{{ route('umum.organisasi.detail', $org->id) }}" class="btn btn-sm btn-primary fw-bold px-3">Lihat Detail →</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">
                    <h5>Belum ada data organisasi yang terdaftar di database.</h5>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>
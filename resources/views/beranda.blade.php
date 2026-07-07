<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - SIM UKK UKM PGT</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .hero-section {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: white;
            padding: 80px 0;
        }
        .card-organisasi {
            transition: transform 0.2s, box-shadow 0.2s;
            border-radius: 10px;
        }
        .card-organisasi:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
        }
    </style>
</head>
<body>

<!-- NAVBAR (Wireframe 4.1) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="{{ route('beranda') }}">
            <span class="badge bg-primary text-white me-2">Logo PGT</span> SIM UKK UKM
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-3">
                <li class="nav-item">
                    <a class="nav-link active fw-bold" href="{{ route('beranda') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">UKK/UKM</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Kegiatan</a>
                </li>
            </ul>
            <div class="d-flex">
                <a href="{{ route('login') }}" class="btn btn-primary fw-bold px-4">LOGIN</a>
            </div>
        </div>
    </div>
</nav>

<!-- HERO BANNER (Wireframe 4.1) -->
<div class="hero-section text-center shadow-sm">
    <div class="container">
        <h1 class="fw-bold mb-2 text-uppercase h2">SISTEM INFORMASI MANAJEMEN UKK UKM TERINTEGRASI</h1>
        <p class="lead mb-4 fw-normal text-white-50">Politeknik Gajah Tunggal</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('daftar') }}" class="btn btn-warning text-dark fw-bold px-4 py-2">Daftar Sekarang</a>
            <a href="#" class="btn btn-light text-primary fw-bold px-4 py-2">Lihat Jadwal</a>
        </div>
    </div>
</div>

<!-- DAFTAR UKK & UKM (Wireframe 4.1) -->
<div class="container my-5">
    <h4 class="fw-bold mb-4 text-dark border-bottom pb-2">DAFTAR UKK & UKM:</h4>
    
    <div class="row g-4">
        <!-- 1. Card PATAKA -->
        <div class="col-md-4">
            <div class="card h-100 card-organisasi shadow-sm border-0">
                <div class="bg-light text-center py-5 border-bottom rounded-top position-relative">
                    <div class="text-muted small mb-2">[Foto/Logo]</div>
                    <h5 class="fw-bold text-primary mb-0">PATAKA</h5>
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <p class="card-text text-muted small flex-grow-1">Pasukan Tanda Kehormatan PGT</p>
                    <a href="#" class="btn btn-outline-primary btn-sm w-100 fw-bold py-2 mt-3">Detail</a>
                </div>
            </div>
        </div>

        <!-- 2. Card PADUS -->
        <div class="col-md-4">
            <div class="card h-100 card-organisasi shadow-sm border-0">
                <div class="bg-light text-center py-5 border-bottom rounded-top position-relative">
                    <div class="text-muted small mb-2">[Foto/Logo]</div>
                    <h5 class="fw-bold text-primary mb-0">PADUS</h5>
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <p class="card-text text-muted small flex-grow-1">Paduan Suara PGT</p>
                    <a href="#" class="btn btn-outline-primary btn-sm w-100 fw-bold py-2 mt-3">Detail</a>
                </div>
            </div>
        </div>

        <!-- 3. Card FUTSAL -->
        <div class="col-md-4">
            <div class="card h-100 card-organisasi shadow-sm border-0">
                <div class="bg-light text-center py-5 border-bottom rounded-top position-relative">
                    <div class="text-muted small mb-2">[Foto/Logo]</div>
                    <h5 class="fw-bold text-primary mb-0">FUTSAL</h5>
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <p class="card-text text-muted small flex-grow-1">UKM Olahraga Futsal</p>
                    <a href="#" class="btn btn-outline-primary btn-sm w-100 fw-bold py-2 mt-3">Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
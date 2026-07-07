<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIM UKK UKM')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            letter-spacing: 0.5px;
        }
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- NAVBAR UTAMA DINAMIS -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            @if(Auth::check() && Auth::user()->nim == null)
                <a class="navbar-brand fw-bold text-warning" href="{{ route('admin.dashboard') }}">BAAK KEMAHASISWAAN PANEL</a>
            @elseif(Auth::check() && Auth::user()->peranOrganisasi && strcasecmp(Auth::user()->peranOrganisasi->role, 'Pengurus') === 0)
                <a class="navbar-brand fw-bold text-primary" href="{{ route('pengurus.dashboard') }}">PANEL PENGURUS: {{ $namaOrganisasi ?? 'PATAKA' }}</a>
            @else
                <a class="navbar-brand fw-bold text-success" href="{{ route('dashboard') }}">BUKU SAKU DIGITAL MAHASISWA</a>
            @endif

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-3">
                    @if(Auth::check() && Auth::user()->peranOrganisasi && strcasecmp(Auth::user()->peranOrganisasi->role, 'Pengurus') === 0)
                        <li class="nav-item">
                            <a class="nav-link text-white fw-bold" href="{{ route('pengurus.dashboard') }}">Manajemen Kegiatan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white fw-bold" href="{{ route('pengurus.kelola-poin') }}">📝 Kelola Poin Manual</a>
                        </li>
                    @endif
                </ul>
                
                <div class="d-flex align-items-center">
                    @if(Auth::check())
                        @if(Auth::user()->foto)
                            <img src="{{ asset('uploads/profil/'.Auth::user()->foto) }}" class="rounded-circle me-2 border border-light" width="32" height="32" style="object-fit: cover;">
                        @endif
                        <span class="navbar-text text-white me-3">
                            <a href="{{ route('profil.edit') }}" class="text-white text-decoration-none fw-bold">{{ Auth::user()->nama }}</a>
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm fw-bold">LOGOUT</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA HALAMAN -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
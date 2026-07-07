<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Kontrol - SIM UKK UKM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            overflow-x: hidden;
        }
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }
        /* Sidebar Kiri Sesuai Figma */
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background: #343a40;
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        #sidebar .sidebar-header {
            padding: 20px;
            background: #2b3035;
            font-weight: bold;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
        }
        #sidebar ul li a {
            padding: 12px 20px;
            font-size: 0.95rem;
            display: block;
            color: #c2c7d0;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }
        #sidebar ul li a:hover, #sidebar ul li.active > a {
            color: #fff;
            background: #495057;
        }
        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid #495057;
            padding: 15px 20px;
            background: #2b3035;
        }
        /* Area Konten Kanan */
        #content {
            width: 100%;
            padding: 25px;
        }
        .navbar-content-top {
            background: #fff;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,.04);
        }
    </style>
    @yield('styles')
</head>
<body>

<div class="wrapper">
    <!-- SIDEBAR KIRI DINAMIS -->
    <nav id="sidebar">
        
        <!-- ========================================== -->
        <!-- OPSI 1: SIDEBAR JIKA LOGIN SEBAGAI ADMIN BAAK -->
        <!-- ========================================== -->
        @if(empty(Auth::user()->nim))
            <div class="sidebar-header d-flex align-items-center text-warning">
                <span class="me-2">👑</span> PANEL ADMIN BAAK
            </div>
            <ul class="list-unstyled components mb-0">
                <li class="{{ Request::is('admin/dashboard*') ? 'active' : '' }}"><a href="{{ route('admin.dashboard') }}">📥 Validasi Proposal</a></li>
                <li class="{{ Request::is('admin/rekap-poin*') ? 'active' : '' }}"><a href="{{ route('admin.rekap-poin') }}">🏆 Verifikasi Poin</a></li>
                <li><a href="#">🏢 Data UKK & UKM</a></li>
                <li><a href="#">📈 Laporan Aktivitas</a></li>
            </ul>

        <!-- ========================================== -->
        <!-- OPSI 2: SIDEBAR JIKA LOGIN SEBAGAI PENGURUS -->
        <!-- ========================================== -->
        @elseif(Auth::user()->peranOrganisasi && strcasecmp(Auth::user()->peranOrganisasi->role, 'Pengurus') === 0)
            <div class="sidebar-header d-flex align-items-center text-primary">
                <span class="me-2">🔳</span> PENGURUS: {{ $namaOrganisasi ?? 'PATAKA' }}
            </div>
            <ul class="list-unstyled components mb-0">
                <li class="{{ Request::is('dashboard') ? 'active' : '' }}"><a href="{{ route('dashboard') }}">🏁 Beranda Ringkasan</a></li>
                <li class="{{ Request::is('pengurus/anggota*') ? 'active' : '' }}"><a href="{{ route('pengurus.anggota.index') }}">👥 Data Anggota</a></li>
                <li class="{{ Request::is('pengurus/kegiatan*') ? 'active' : '' }}"><a href="{{ route('pengurus.kegiatan.index') }}">📅 Jadwal Kegiatan</a></li>
                <li class="{{ Request::is('pengurus/scanner-absensi*') ? 'active' : '' }}"><a href="{{ route('pengurus.scanner') }}">⏱️ Absensi Digital / QR</a></li>
                <li class="{{ Request::is('pengurus/kelola-poin*') ? 'active' : '' }}"><a href="{{ route('pengurus.kelola-poin') }}">📝 Poin Keaktifan</a></li>
                <li class="{{ Request::is('pengurus/proposal*') ? 'active' : '' }}"><a href="{{ route('pengurus.proposal.index') }}">📄 Proposal Kegiatan</a></li>
                <li class="{{ Request::is('pengurus/dokumentasi*') ? 'active' : '' }}"><a href="{{ route('pengurus.dokumentasi.index') }}">📸 Dokumentasi Galeri</a></li>
            </ul>

        <!-- ========================================== -->
        <!-- OPSI 3: SIDEBAR JIKA LOGIN SEBAGAI ANGGOTA BIASA -->
        <!-- ========================================== -->
        @else
            <div class="sidebar-header d-flex align-items-center text-success">
                <span class="me-2">🟢</span> BUKU SAKU ANGGOTA
            </div>
            <ul class="list-unstyled components mb-0">
                <li class="{{ Request::is('dashboard') ? 'active' : '' }}"><a href="{{ route('dashboard') }}">📜 Poin Keaktifan Saya</a></li>
                <li><a href="#">📅 Jadwal & Agenda UKM</a></li>
                <li><a href="#">🏢 Detail & Profil UKM</a></li>
            </ul>
        @endif
        
        <!-- FOOTER SIDEBAR (Sama untuk semua role: Pengaturan & Logout) -->
        <div class="sidebar-footer">
            <ul class="list-unstyled mb-0">
                <li class="mb-2">
                    <a href="{{ route('profil.edit') }}" class="py-1 px-0 text-white small d-block text-decoration-none">
                        ⚙️ Pengaturan Akun
                    </a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-link text-start text-danger p-0 w-100 text-decoration-none small fw-bold">
                            🚪 Keluar Sistem
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <!-- AREA KONTEN KANAN -->
    <div id="content">
        <!-- Top Utility Bar (Strip Atas Figma) -->
        <div class="navbar-content-top d-flex justify-content-between align-items-center mb-4">
            <span class="text-muted small fw-semibold">Politeknik Gajah Tunggal</span>
            
            <div class="d-flex align-items-center">
                <span class="fw-bold text-dark me-2" style="font-size: 0.9rem;">
                    {{ Auth::user()->nama }}
                </span>
                
                <!-- Foto Profil Mini Dinamis -->
                @if(Auth::user()->foto)
                    <img src="{{ asset('uploads/profil/'.Auth::user()->foto) }}" class="rounded-circle border" width="30" height="30" style="object-fit: cover;">
                @else
                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center small fw-bold" style="width: 30px; height: 30px;">
                        {{ substr(Auth::user()->nama, 0, 1) }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Konten Halaman Utama -->
        <div class="container-fluid p-0">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
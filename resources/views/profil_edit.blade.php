@extends('layouts.dashboard')

@section('title', 'Edit Profil Pengguna - SIM UKK UKM')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Judul Halaman Sesuai Header Grid Figma -->
        <h4 class="fw-bold text-dark mb-4">EDIT PROFIL PENGGUNA</h4>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="m-0 fw-bold text-secondary">PENGATURAN INFORMASI AKUN</h5>
            </div>
            <div class="card-body p-4">
                
                @if(session('success'))
                    <div class="alert alert-success py-2 small">{{ session('success') }}</div>
                @endif

                <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- UPLOAD FOTO PROFIL (Blok Abu-abu besar di kiri atas Figma) -->
                    <div class="row mb-4 align-items-center">
                        <div class="col-md-3 text-center">
                            <p class="text-muted small fw-bold mb-2">Foto Profil Saat Ini:</p>
                            @if(Auth::user()->foto)
                                <img src="{{ asset('uploads/profil/'.Auth::user()->foto) }}" class="img-thumbnail rounded shadow-sm" style="width: 140px; height: 140px; object-fit: cover;">
                            @else
                                <div class="bg-light border rounded mx-auto d-flex align-items-center justify-content-center text-muted" style="width: 140px; height: 140px; font-size: 14px;">
                                    [ Gambar Profil ]
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <div class="mb-2">
                                <label class="form-label small fw-bold">Pilih File Foto Baru</label>
                                <input type="file" name="foto" class="form-control form-control-sm" style="max-width: 400px;">
                            </div>
                            <span class="text-muted small d-block">Format: JPG, PNG | Max: 2MB</span>
                        </div>
                    </div>

                    <hr class="text-muted my-4">

                    <!-- INPUT DATA IDENTITAS (Deretan kolom input Figma) -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nama Lengkap:</label>
                            <input type="text" name="nama" class="form-control" value="{{ Auth::user()->nama }}" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nomor Induk Mahasiswa (NIM) - <span class="text-danger">Locked</span></label>
                            <input type="text" class="form-control bg-light text-muted" value="{{ Auth::user()->nim }}" disabled>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold">Email Aktif:</label>
                            <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
                        </div>
                    </div>

                    <!-- SEPARATOR UBAH PASSWORD -->
                    <div class="mt-5 mb-3">
                        <h6 class="fw-bold text-dark text-uppercase" style="letter-spacing: 1px;">--- Ubah Password ---</h6>
                        <span class="text-muted small d-block mb-3">(Kosongkan jika tidak ingin merubah password saat ini)</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Password Baru:</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password baru">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Konfirmasi Password Baru:</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <!-- TOMBOL AKSI (Pojok kanan bawah sesuai sketsa Figma) -->
                    <div class="d-flex justify-content-end gap-2 mt-5">
                        <a href="{{ route('dashboard') }}" class="btn btn-light px-4 fw-bold border">BATAL</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">SIMPAN PERUBAHAN PROFIL</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
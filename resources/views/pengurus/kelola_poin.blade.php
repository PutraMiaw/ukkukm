@extends('layouts.dashboard')

@section('title', 'Kelola Poin Keaktifan - SIM UKK UKM')

@section('content')
<div class="row g-4">
    <!-- HEADER HALAMAN -->
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold text-dark m-0">KELOLA POIN KEAKTIFAN</h4>
            <p class="text-muted small mb-0">Organisasi: <strong>{{ $namaOrganisasi }}</strong></p>
        </div>
    </div>

    <!-- NOTIFIKASI SUKSES / ERROR -->
    <div class="col-12">
        @if(session('sukses'))
            <div class="alert alert-success alert-dismissible fade show small py-2" role="alert">
                {{ session('sukses') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 0.75rem 1rem;"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger small py-2">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- UTILITY BAR: CARI ANGGOTA & TOMBOL REKAP -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-3">
                <form action="{{ route('pengurus.kelola-poin') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-8 col-sm-7">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">🔍</span>
                            <input type="text" name="cari" class="form-control border-start-0 bg-light" 
                                   placeholder="Ketik NIM atau Nama Anggota..." value="{{ $kataKunci }}">
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-5 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Cari Anggota</button>
                        @if($kataKunci)
                            <a href="{{ route('pengurus.kelola-poin') }}" class="btn btn-light border fw-bold">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 📊 REKAP POIN ANGGOTA (Sesuai Tabel Utama Figma) -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">REKAP POIN ANGGOTA</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" class="ps-4 py-3" width="150">NIM</th>
                                <th scope="col" class="py-3">Nama Anggota</th>
                                <th scope="col" class="py-3 text-center" width="180">Total Poin Valid</th>
                                <th scope="col" class="pe-4 py-3 text-center" width="220">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daftarMahasiswa as $mhs)
                                <tr>
                                    <td class="ps-4 fw-semibold text-secondary">{{ $mhs->nim }}</td>
                                    <td class="fw-bold text-dark">{{ $mhs->nama }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-success-subtle text-success fs-6 px-3 py-1 rounded-pill fw-bold border border-success">
                                            {{ $mhs->total_poin ?? 0 }} Poin
                                        </span>
                                    </td>
                                    <td class="pe-4 text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <button type="button" class="btn btn-sm btn-light border fw-bold px-3">
                                                Detail
                                            </button>
                                            <!-- Tombol trigger modal suntik poin -->
                                            <button type="button" class="btn btn-sm btn-primary fw-bold px-3" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalTambahPoin{{ $mhs->id }}">
                                                + Tambah
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- 🔳 MODAL INPUT POIN MANUAL PER ANGGOTA -->
                                <div class="modal fade" id="modalTambahPoin{{ $mhs->id }}" static="true" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-dark text-white py-3">
                                                <h6 class="modal-title fw-bold">➕ Input Poin Manual Anggota</h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-toggle="modal" data-bs-target="#modalTambahPoin{{ $mhs->id }}"></button>
                                            </div>
                                            <form action="{{ route('pengurus.simpan-poin-manual') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $mhs->id }}">
                                                
                                                <div class="modal-body p-4">
                                                    <div class="mb-3 bg-light p-2 rounded border">
                                                        <small class="text-muted d-block">Penerima Poin:</small>
                                                        <strong class="text-dark">{{ $mhs->nama }}</strong> <span class="text-muted">({{ $mhs->nim }})</span>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Nama Agenda / Kegiatan:</label>
                                                        <input type="text" name="nama_kegiatan" class="form-control" placeholder="Contoh: Panitia Seminar Donor Darah" required>
                                                    </div>
                                                    
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label class="form-label small fw-bold">Jumlah Suntikan Poin:</label>
                                                            <input type="number" name="jumlah_poin" class="form-control" min="1" placeholder="Masukkan angka bobot poin" required>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="mb-0">
                                                        <label class="form-label small fw-bold">Keterangan Jabatan / Alasan:</label>
                                                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Menjadi Ketua Panitia Acara" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light border-top-0 d-flex justify-content-end gap-2 py-3">
                                                    <button type="button" class="btn btn-sm btn-light border fw-bold px-3" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-sm btn-primary fw-bold px-3">Kirim Usulan Poin</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <span class="fs-2 mb-2 d-block">🔍</span>
                                        Data mahasiswa atau anggota dengan kata kunci tersebut tidak ditemukan.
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
@endsection
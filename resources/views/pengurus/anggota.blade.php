@extends('layouts.dashboard')

@section('title', 'Data Anggota Organisasi - SIM UKK UKM')

@section('content')
<div class="row g-4">
    <!-- HEADER HALAMAN -->
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold text-dark m-0">DATA ANGGOTA ORGANISASI</h4>
            <p class="text-muted small mb-0">Memantau daftar seluruh mahasiswa yang tergabung secara aktif di dalam {{ $namaOrganisasi ?? 'Organisasi' }}.</p>
        </div>
    </div>

    <!-- PENCARIAN ANGGOTA -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-3">
                <form action="{{ route('pengurus.anggota.index') }}" method="GET" class="row g-2">
                    <div class="col-md-10">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted">🔍</span>
                            <input type="text" name="cari" class="form-control border-start-0" placeholder="Cari nama atau NIM anggota..." value="{{ $kataKunci ?? '' }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Cari Anggota</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TABEL DATA ANGGOTA -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">📋 Daftar Anggota Terdaftar</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" class="ps-4 py-3" width="60">No</th>
                                <th scope="col" class="py-3">NIM</th>
                                <th scope="col" class="py-3">Nama Lengkap</th>
                                <th scope="col" class="py-3">Email</th>
                                <th scope="col" class="py-3 text-center" width="150">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daftarAnggota as $index => $anggota)
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">{{ $index + 1 }}</td>
                                    <td class="fw-bold text-primary">{{ $anggota->user->nim ?? '-' }}</td>
                                    <td class="fw-bold text-dark">{{ $anggota->user->nama ?? '-' }}</td>
                                    <td class="text-muted small">{{ $anggota->user->email ?? '-' }}</td>
                                    <td class="text-center">
                                        @if(strcasecmp($anggota->status_keanggotaan, 'Aktif') === 0)
                                            <span class="badge bg-success-subtle text-success border border-success px-3 py-1 fw-bold rounded-pill">AKTIF</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary px-3 py-1 fw-bold rounded-pill">{{ strtoupper($anggota->status_keanggotaan) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <span class="fs-2 mb-2 d-block">👥</span>
                                        Tidak ada data anggota yang ditemukan.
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
@extends('layouts.dashboard')

@section('title', 'Verifikasi Klaim Poin - SIM UKK UKM')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <h4 class="fw-bold text-dark m-0">VERIFIKASI POIN MANUAL MAHASISWA</h4>
        <p class="text-muted small">Periksa klaim poin kegiatan luar kampus/mandiri yang diajukan pengurus untuk disahkan masuk transkrip.</p>
    </div>

    <div class="col-12">
        @if(session('sukses'))
            <div class="alert alert-success alert-dismissible fade show small py-2" role="alert">
                ✅ {{ session('sukses') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 0.75rem 1rem;"></button>
            </div>
        @endif
    </div>

    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">📋 Log Pengajuan Klaim Poin</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" class="ps-4 py-3" width="60">No</th>
                                <th scope="col" class="py-3">Mahasiswa (NIM)</th>
                                <th scope="col" class="py-3">Diajukan Oleh</th>
                                <th scope="col" class="py-3">Nama Kegiatan & Keterangan</th>
                                <th scope="col" class="py-3 text-center" width="100">Bobot</th>
                                <th scope="col" class="py-3 text-center" width="120">Status</th>
                                <th scope="col" class="pe-4 py-3 text-center" width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daftarPoinManual as $index => $poin)
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">{{ $index + 1 }}</td>
                                    <td>
                                        <span class="fw-bold text-dark d-block">{{ $poin->user->nama ?? '-' }}</span>
                                        <small class="text-muted">NIM. {{ $poin->user->nim ?? '-' }}</small>
                                    </td>
                                    <td class="small fw-semibold text-primary">{{ $poin->organisasi->nama_organisasi ?? '-' }}</td>
                                    <td>
                                        <span class="fw-bold text-dark d-block">{{ $poin->nama_kegiatan }}</span>
                                        <small class="text-muted d-block" style="font-size: 12px;">Ket: {{ $poin->keterangan }}</small>
                                    </td>
                                    <td class="text-center fw-bold text-success">+{{ $poin->jumlah_poin }}</td>
                                    <td class="text-center">
                                        @if(strcasecmp($poin->status, 'DISETUJUI') === 0)
                                            <span class="badge bg-success-subtle text-success border border-success px-2 py-1 fw-bold rounded">DISETUJUI</span>
                                        @elseif(strcasecmp($poin->status, 'DITOLAK') === 0)
                                            <span class="badge bg-danger-subtle text-danger border border-danger px-2 py-1 fw-bold rounded">DITOLAK</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning border border-warning px-2 py-1 fw-bold rounded">PENDING</span>
                                        @endif
                                    </td>
                                    <td class="pe-4 text-center">
                                        @if(strcasecmp($poin->status, 'PENDING') === 0)
                                            <form action="{{ route('admin.poin-manual.validasi', $poin->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="DISETUJUI">
                                                <button type="submit" class="btn btn-sm btn-success fw-bold px-2 py-1 me-1" style="font-size: 12px;">Sahkah</button>
                                            </form>
                                            <form action="{{ route('admin.poin-manual.validasi', $poin->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="DITOLAK">
                                                <button type="submit" class="btn btn-sm btn-danger fw-bold px-2 py-1" style="font-size: 12px;">Tolak</button>
                                            </form>
                                        @else
                                            <span class="text-muted small italic">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <span class="fs-2 mb-2 d-block">📋</span>
                                        Belum ada riwayat pengajuan klaim poin manual.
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
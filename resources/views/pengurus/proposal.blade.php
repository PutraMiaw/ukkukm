@extends('layouts.dashboard')

@section('title', 'Manajemen Proposal Kegiatan - SIM UKK UKM')

@section('content')
<div class="row g-4">
    <!-- HEADER HALAMAN -->
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold text-dark m-0">PROPOSAL KEGIATAN</h4>
            <p class="text-muted small mb-0">Ajukan berkas proposal kegiatan untuk mendapatkan validasi dan persetujuan dari BAAK.</p>
        </div>
    </div>

    <!-- NOTIFIKASI SUKSES / ERROR -->
    <div class="col-12">
        @if(session('sukses'))
            <div class="alert alert-success alert-dismissible fade show small py-2" role="alert">
                ✅ {{ session('sukses') }}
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

    <!-- SISI KIRI: FORM UNGHAH PROPOSAL -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">📤 Unggah Proposal Baru</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('pengurus.proposal.unggah') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama / Judul Kegiatan:</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Proposal Seminar Cyber Security" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih Berkas PDF:</label>
                        <input type="file" name="berkas" class="form-control" accept="application/pdf" required>
                        <div class="form-text text-muted" style="font-size: 11px;">Format wajib .pdf (Maksimal ukuran sesuai sistem)</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold">Kirim ke BAAK</button>
                </form>
            </div>
        </div>
    </div>

    <!-- SISI KANAN: TABEL RIWAYAT PROPOSAL (DENGAN KOLOM ALASAN) -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">📜 Riwayat Pengajuan Berkas</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" class="ps-4 py-3" width="60">No</th>
                                <th scope="col" class="py-3">Judul Kegiatan</th>
                                <th scope="col" class="py-3" width="130">Tanggal Ajuan</th>
                                <th scope="col" class="py-3 text-center" width="120">Status</th>
                                <!-- 💡 Tambah kolom Catatan / Alasan -->
                                <th scope="col" class="py-3 text-start" width="180">Catatan BAAK</th>
                                <th scope="col" class="pe-4 py-3 text-center" width="90">Unduh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daftarProposal as $index => $proposal)
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">{{ $index + 1 }}</td>
                                    <td class="fw-bold text-dark">{{ $proposal->judul_kegiatan }}</td>
                                    <td class="text-muted small">
                                        {{ \Carbon\Carbon::parse($proposal->created_at)->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="text-center">
                                        @if(strcasecmp($proposal->status, 'DISETUJUI') === 0)
                                            <span class="badge bg-success-subtle text-success border border-success px-2 py-1 fw-bold rounded">DISETUJUI</span>
                                        @elseif(strcasecmp($proposal->status, 'DITOLAK') === 0)
                                            <span class="badge bg-danger-subtle text-danger border border-danger px-2 py-1 fw-bold rounded">DITOLAK</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning border border-warning px-2 py-1 fw-bold rounded">PENDING</span>
                                        @endif
                                    </td>
                                    <!-- 💡 DATA DINAMIS ALASAN PENOLAKAN -->
                                    <td>
                                        @if(strcasecmp($proposal->status, 'DITOLAK') === 0)
                                            <span class="text-danger small fw-semibold">
                                                ❌ {{ $proposal->catatan_admin ?? 'Tidak ada alasan spesifik.' }}
                                            </span>
                                        @elseif(strcasecmp($proposal->status, 'DISETUJUI') === 0)
                                            <span class="text-success small">
                                                🟢 Berkas diverifikasi aman.
                                            </span>
                                        @else
                                            <span class="text-muted small italic">
                                                ⏳ Menunggu antrean berkas...
                                            </span>
                                        @endif
                                    </td>
                                    <td class="pe-4 text-center">
                                        <a href="{{ asset('uploads/proposal/' . $proposal->file_pdf) }}" target="_blank" class="btn btn-sm btn-light border p-1 px-2 fw-bold" title="Lihat/Download PDF">
                                            📄
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <span class="fs-2 mb-2 d-block">📂</span>
                                        Belum ada riwayat pengajuan proposal kegiatan.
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
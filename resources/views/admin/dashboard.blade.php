@extends('layouts.dashboard')

@section('title', 'Dashboard Admin BAAK - SIM UKK UKM')

@section('content')
<div class="row g-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold text-dark m-0">PANEL DIREKTORAT BAAK</h4>
            <p class="text-muted small mb-0">Sistem Validasi Proposal Kegiatan dan Verifikasi Pengajuan Poin Mahasiswa.</p>
        </div>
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
                <h6 class="m-0 fw-bold text-dark">📥 Permohonan Validasi Proposal Kegiatan</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" class="ps-4 py-3" width="60">No</th>
                                <th scope="col" class="py-3">Organisasi / UKM</th>
                                <th scope="col" class="py-3">Judul Kegiatan</th>
                                <th scope="col" class="py-3" width="130">Berkas</th>
                                <th scope="col" class="py-3 text-center" width="120">Status</th>
                                <th scope="col" class="pe-4 py-3 text-center" width="220">Aksi Validasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daftarProposal as $index => $proposal)
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">{{ $index + 1 }}</td>
                                    <td class="fw-bold text-primary">{{ $proposal->organisasi->nama_organisasi ?? '-' }}</td>
                                    <td class="fw-bold text-dark">
                                        {{ $proposal->judul_kegiatan }}
                                        @if(strcasecmp($proposal->status, 'DITOLAK') === 0 && !empty($proposal->alasan))
                                            <small class="text-danger d-block mt-1 fw-normal">❌ Alasan: "{{ $proposal->alasan }}"</small>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ asset('uploads/proposal/' . $proposal->file_pdf) }}" target="_blank" class="btn btn-sm btn-outline-danger py-1 px-2 fw-semibold" style="font-size: 12px;">
                                            📄 Lihat PDF
                                        </a>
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
                                    <td class="pe-4 text-center">
                                        @if(strcasecmp($proposal->status, 'PENDING') === 0)
                                            <form action="{{ route('admin.proposal.validasi', $proposal->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="DISETUJUI">
                                                <button type="submit" class="btn btn-sm btn-success fw-bold px-2 py-1 me-1">Setujui</button>
                                            </form>
                                            
                                            <button type="button" class="btn btn-sm btn-danger fw-bold px-2 py-1" data-bs-toggle="modal" data-bs-target="#modalTolak{{ $proposal->id }}">
                                                Tolak
                                            </button>

                                            <div class="modal fade text-start" id="modalTolak{{ $proposal->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content border-0 shadow">
                                                        <div class="modal-header bg-danger text-white">
                                                            <h6 class="modal-title fw-bold">❌ Tolak Proposal Kegiatan</h6>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="{{ route('admin.proposal.validasi', $proposal->id) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="status" value="DITOLAK">
                                                            <div class="modal-body">
                                                                <p class="small text-muted mb-3">Berikan alasan penolakan secara jelas agar pengurus UKM/UKK dapat mengevaluasi dan merevisi berkas mereka.</p>
                                                                <div class="mb-3">
                                                                    <label class="form-label small fw-bold">Alasan Penolakan:</label>
                                                                    <textarea name="alasan" class="form-control" rows="3" placeholder="Contoh: Lampiran anggaran biaya tidak logis atau format tanda tangan salah." required></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer py-2 bg-light">
                                                                <button type="button" class="btn btn-sm btn-light border fw-bold" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-sm btn-danger fw-bold">Kirim Penolakan</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted small italic">Selesai Diproses</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <span class="fs-2 mb-2 d-block">📥</span>
                                        Belum ada pengajuan proposal kegiatan yang masuk hari ini.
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
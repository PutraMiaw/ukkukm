@extends('layouts.dashboard')

@section('title', 'Manajemen Kegiatan UKK/UKM - SIM UKK UKM')

@section('content')
<div class="row g-4">
    <!-- HEADER HALAMAN -->
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold text-dark m-0">MANAJEMEN KEGIATAN</h4>
            <p class="text-muted small mb-0">Kelola jadwal, lokasi, dan token absensi digital <strong>{{ $namaOrganisasi }}</strong>.</p>
        </div>
        <!-- Tombol Tambah Kegiatan Sesuai Layout Figma -->
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahKegiatan">
            ➕ Buat Kegiatan Baru
        </button>
    </div>

    <!-- NOTIFIKASI INFORMASI & VALIDASI -->
    <div class="col-12">
        @if(session('sukses'))
            <div class="alert alert-success alert-dismissible fade show small py-2" role="alert">
                ✅ {{ session('sukses') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 0.75rem 1rem;"></button>
            </div>
        @endif
        @if(session('error_blokir'))
            <div class="alert alert-danger small py-2 fw-semibold">
                🛑 {{ session('error_blokir') }}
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

    <!-- TABEL UTAMA DAFTAR KEGIATAN (Sesuai Grid Figma) -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">RIWAYAT AGENDA & KEGIATAN</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" class="ps-4 py-3" width="60">No</th>
                                <th scope="col" class="py-3">Nama Kegiatan</th>
                                <th scope="col" class="py-3">Lokasi / Tempat</th>
                                <th scope="col" class="py-3 text-center" width="100">Bobot</th>
                                <th scope="col" class="py-3" width="180">Waktu Mulai</th>
                                <th scope="col" class="py-3 text-center" width="130">Visibilitas</th>
                                <th scope="col" class="pe-4 py-3 text-center" width="150">Token QR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daftarKegiatan as $index => $kegiatan)
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">{{ $index + 1 }}</td>
                                    <td class="fw-bold text-dark">{{ $kegiatan->nama_kegiatan }}</td>
                                    <td class="fw-semibold text-secondary">📍 {{ $kegiatan->tempat }}</td>
                                    <td class="text-center fw-bold text-success">+{{ $kegiatan->poin }} Poin</td>
                                    <td class="text-muted small">
                                        {{ \Carbon\Carbon::parse($kegiatan->waktu_mulai)->translatedFormat('d M Y, H:i') }} WIB
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $kegiatan->visibilitas === 'Publik' ? 'bg-success-subtle text-success border border-success' : 'bg-secondary-subtle text-secondary border border-secondary' }} px-2 py-1 fw-bold rounded">
                                            {{ $kegiatan->visibilitas }}
                                        </span>
                                    </td>
                                    <td class="pe-4 text-center">
                                        <code class="bg-light text-danger px-2 py-1 border rounded fw-bold">
                                            {{ $kegiatan->qr_token }}
                                        </code>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <span class="fs-2 mb-2 d-block">📅</span>
                                        Belum ada jadwal kegiatan yang diterbitkan untuk organisasi ini.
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

<!-- 🔳 MODAL FORM: TAMBAH KEGIATAN BARU -->
<div class="modal fade" id="modalTambahKegiatan" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-3">
                <h6 class="modal-title fw-bold">➕ Rancang & Buat Kegiatan Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            @if(!$punyaProposalDisetujui)
                <div class="modal-body p-4 text-center">
                    <span class="fs-1 mb-2 d-block">🔒</span>
                    <h6 class="fw-bold text-danger">Akses Pembuatan Agenda Dikunci</h6>
                    <p class="text-muted small mb-0">Organisasi Anda saat ini belum memiliki proposal yang berstatus <strong>DISETUJUI</strong> oleh pihak BAAK. Silakan ajukan berkas proposal terlebih dahulu di menu dashboard utama.</p>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-secondary fw-bold" data-bs-dismiss="modal">Tutup</button>
                </div>
            @else
                <form action="{{ route('pengurus.kegiatan.simpan') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Nama Kegiatan / Agenda:</label>
                                <input type="text" name="nama_kegiatan" class="form-control" placeholder="Contoh: Latihan Rutin Mingguan Komando" required>
                            </div>
                            
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Lokasi / Tempat Pelaksanaan:</label>
                                <input type="text" name="tempat" class="form-control" placeholder="Contoh: Lapangan Utama Politeknik" required>
                            </div>
                            
                            <!-- 🛠️ BAGIAN YANG DIUBAH: min="1" menjadi min="0" -->
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Bobot Poin Kehadiran:</label>
                                <input type="number" name="poin" class="form-control" min="0" placeholder="Contoh: 0" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Waktu Mulai:</label>
                                <input type="datetime-local" name="waktu_mulai" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Waktu Selesai:</label>
                                <input type="datetime-local" name="waktu_selesai" class="form-control" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Visibilitas Agenda:</label>
                                <select name="visibilitas" class="form-select" required>
                                    <option value="Publik">Publik (Dapat Dilihat Semua Mahasiswa)</option>
                                    <option value="Privat">Privat (Khusus Internal Anggota)</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Deskripsi Kegiatan (Opsional):</label>
                                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tuliskan detail singkat mengenai agenda acara..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0 d-flex justify-content-end gap-2 py-3">
                        <button type="button" class="btn btn-sm btn-light border fw-bold px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-primary fw-bold px-4">Terbitkan & Generate QR</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
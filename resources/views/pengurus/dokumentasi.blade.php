@extends('layouts.dashboard')

@section('title', 'Dokumentasi Galeri - SIM UKK UKM')

@section('content')
<div class="row g-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold text-dark m-0">📸 DOKUMENTASI GALERI</h4>
            <p class="text-muted small mb-0">Kelola album dokumentasi visual kegiatan untuk konsumsi laporan BAAK, dashboard umum, dan anggota.</p>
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

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">📤 Unggah Momen Kegiatan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('pengurus.dokumentasi.unggah') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Hubungkan ke Agenda Kegiatan (Opsional):</label>
                        <select name="kegiatan_id" class="form-select" style="font-size: 14px;">
                            <option value="">-- Umum / Di Luar Agenda Resmi --</option>
                            @foreach($daftarKegiatan as $keg)
                                <option value="{{ $keg->id }}">{{ $keg->nama_kegiatan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih File Foto Gambar:</label>
                        <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/jpg" required>
                        <div class="form-text text-muted" style="font-size: 11px;">Format wajib .jpg, .jpeg, .png (Maksimal 3MB)</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Caption / Keterangan Foto:</label>
                        <textarea name="keterangan_foto" class="form-control" rows="3" placeholder="Tuliskan deskripsi singkat keseruan momen ini..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan ke Galeri</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="m-0 fw-bold text-dark">🖼️ Album Foto Terbuka</h6>
            </div>
            <div class="card-body">
                <div class="row row-cols-1 row-cols-sm-2 g-3">
                    @forelse($galeriFoto as $foto)
                        <div class="col">
                            <div class="card h-100 border border-light shadow-sm overflow-hidden">
                                <img src="{{ asset('uploads/galeri/' . $foto->foto) }}" class="card-img-top" alt="Momen" style="height: 200px; object-fit: cover;">
                                <div class="card-body p-3">
                                    <span class="badge bg-primary-subtle text-primary border border-primary px-2 py-1 small rounded mb-2 d-inline-block" style="font-size: 11px;">
                                        📍 {{ $foto->kegiatan->nama_kegiatan ?? 'Aktivitas Umum' }}
                                    </span>
                                    <p class="card-text text-dark small fw-medium mb-0">"{{ $foto->keterangan_foto }}"</p>
                                </div>
                                <div class="card-footer bg-white border-0 pt-0 pb-3 ps-3">
                                    <small class="text-muted" style="font-size: 11px;">Diunggah: {{ \Carbon\Carbon::parse($foto->created_at)->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 text-muted">
                            <span class="fs-2 mb-2 d-block">📸</span>
                            Belum ada koleksi foto dokumentasi yang diunggah.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Anggota - SIM UKK UKM PGT</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .auth-card { max-width: 500px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">

<div class="container my-4">
    <div class="card auth-card mx-auto bg-white p-4">
        <div class="text-center mb-4">
            <h5 class="fw-bold text-primary">DAFTAR ANGGOTA BARU</h5>
            <p class="text-muted small">Lengkapi data diri Anda untuk membuat akun baru</p>
        </div>

        <form action="{{ url('/daftar') }}" method="POST">
            @csrf

            <!-- Input Nama Lengkap -->
            <div class="mb-3">
                <label for="nama" class="form-label small fw-bold">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" 
                       value="{{ old('nama') }}" placeholder="Contoh: Tangguh Putra M.">
                @error('nama')
                    <div class="invalid-feedback small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Input NIM -->
            <div class="mb-3">
                <label for="nim" class="form-label small fw-bold">Nomor Induk Mahasiswa (NIM)</label>
                <input type="text" name="nim" id="nim" class="form-control @error('nim') is-invalid @enderror" 
                       value="{{ old('nim') }}" placeholder="Contoh: 2404028">
                @error('nim')
                    <div class="invalid-feedback small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Input Email -->
            <div class="mb-3">
                <label for="email" class="form-label small fw-bold">Email Aktif</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                       value="{{ old('email') }}" placeholder="Contoh: nama@student.pgt.ac.id">
                @error('email')
                    <div class="invalid-feedback small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Input Password -->
            <div class="mb-3">
                <label for="password" class="form-label small fw-bold">Password</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" 
                       placeholder="Minimal 6 karakter">
                @error('password')
                    <div class="invalid-feedback small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Input Konfirmasi Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label small fw-bold">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" 
                       placeholder="Ulangi password Anda">
            </div>

            <!-- Tombol Aksi Daftar -->
            <button type="submit" class="btn btn-primary w-100 fw-bold mb-3">DAFTAR SEKARANG</button>
            
            <div class="text-center">
                <p class="text-muted small mb-0">Sudah memiliki akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Masuk di sini</a></p>
            </div>
        </form>
    </div>
</div>

</body>
</html>
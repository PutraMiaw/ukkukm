<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SIM UKK UKM PGT</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .auth-card { max-width: 450px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">

<div class="container">
    <div class="card auth-card mx-auto bg-white p-4">
        <div class="text-center mb-4">
            <h5 class="fw-bold text-primary">SIM UKK UKM PGT</h5>
            <p class="text-muted small">Silakan masuk ke akun Anda</p>
        </div>

        <!-- Notifikasi Sukses Pendaftaran Akun -->
        @if(session('sukses_daftar'))
            <div class="alert alert-success small py-2" role="alert">
                {{ session('sukses_daftar') }}
            </div>
        @endif

        <!-- Penanganan Logika Error Utama -->
        @if($errors->has('login_error'))
            <div class="alert alert-danger small py-2" role="alert">
                {{ $errors->first('login_error') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            
            <!-- Input Fleksibel NIM / Email -->
            <div class="mb-3">
                <label for="login_input" class="form-label small fw-bold">Email atau NIM</label>
                <input type="text" name="login_input" id="login_input" 
                       class="form-content form-control @error('login_input') is-invalid @enderror" 
                       value="{{ old('login_input') }}" placeholder="Masukkan Email atau NIM Anda">
                @error('login_input')
                    <div class="invalid-feedback small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Input Password -->
            <div class="mb-4">
                <label for="password" class="form-label small fw-bold">Password</label>
                <input type="password" name="password" id="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       placeholder="Masukkan Password Anda">
                @error('password')
                    <div class="invalid-feedback small">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tombol Aksi Masuk -->
            <button type="submit" class="btn btn-primary w-100 fw-bold mb-3">MASUK</button>
            
            <div class="text-center">
                <p class="text-muted small mb-0">Belum punya akun? <a href="{{ route('daftar') }}" class="text-decoration-none fw-bold">Daftar Sekarang</a></p>
            </div>
        </form>
    </div>
</div>

</body>
</html>
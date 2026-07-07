<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan Form Login
    public function tampilLogin()
    {
        return view('auth.login');
    }

    // Memproses Verifikasi Login
    public function prosesLogin(Request $request)
    {
        // Validasi Inputan
        $kredensial = $request->validate([
            'login_input' => 'required', // Bisa berisi Email atau NIM sesuai wireframe 4.2
            'password' => 'required',
        ], [
            'login_input.required' => 'NIM atau Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cek login menggunakan Email atau NIM secara dinamis
        $fieldId = filter_var($request->login_input, FILTER_VALIDATE_EMAIL) ? 'email' : 'nim';

        $ingatAkses = [
            $fieldId => $request->login_input,
            'password' => $request->password
        ];

        if (Auth::attempt($ingatAkses)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        // Jika Gagal Login
        return back()->withErrors([
            'login_error' => 'Kredensial yang dimasukkan tidak cocok dengan data kami.',
        ])->withInput($request->only('login_input'));
    }

    // Menampilkan Form Pendaftaran
    public function tampilDaftar()
    {
        return view('auth.daftar');
    }

    // Memproses Registrasi Akun Mahasiswa Baru
    public function prosesDaftar(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:25|unique:users,nim',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed', // Harus ada input password_confirmation
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.max' => 'NIM maksimal 25 karakter.',
            'nim.unique' => 'NIM ini sudah terdaftar di sistem.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan.',
            'password.required' => 'Password tidak boleh kosong.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Simpan Data User ke Database
        User::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('sukses_daftar', 'Akun berhasil dibuat! Silakan masuk.');
    }

    // Memutus Sesi Pengguna (Logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}

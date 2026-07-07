<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Fungsi bawaan untuk dashboard
    public function indeks()
    {
        $user = Auth::user();

        // 1. Jika tidak memiliki NIM, maka dia dipastikan Admin BAAK
        if (empty($user->nim)) {
            return redirect()->route('admin.dashboard');
        }

        // 2. Cek relasi peranOrganisasi berdasarkan kolom 'role' yang asli dari database
        if ($user->peranOrganisasi && isset($user->peranOrganisasi->role)) {

            // strcasecmp berguna agar pengecekan aman dari perbedaan huruf besar/kecil (case-insensitive)
            if (strcasecmp($user->peranOrganisasi->role, 'Pengurus') === 0) {
                return redirect()->route('pengurus.dashboard');
            }
        }

        // 3. Jika nilai kolom role bukan 'Pengurus', otomatis diarahkan ke Anggota
        return redirect()->route('anggota.dashboard');
    }

    // 💡 TAMBAHKAN DUA FUNGSI INI:
    public function editProfil()
    {
        return view('profil_edit');
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($user->foto && file_exists(public_path('uploads/profil/' . $user->foto))) {
                unlink(public_path('uploads/profil/' . $user->foto));
            }

            // Upload foto baru
            $file = $request->file('foto');
            $namaFile = time() . '_' . $user->nim . '.' . $file->getClientOriginalExtension();

            // Pastikan folder public/uploads/profil sudah ada secara manual
            $file->move(public_path('uploads/profil'), $namaFile);

            $user->foto = $namaFile;
        }

        $user->save();
        return redirect()->back()->with('sukses', 'Profil berhasil diperbarui!');
    }
}

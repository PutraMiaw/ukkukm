<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\RiwayatPoin;
use Illuminate\Http\Request;

class ProposalController extends Controller
{
    // 1. Menampilkan Semua Berkas Proposal yang Diajukan oleh Pengurus UKM/UKK
    public function indeks()
    {
        // Tarik data proposal beserta relasi nama organisasinya
        $daftarProposal = Proposal::with('organisasi')
            ->orderByRaw("FIELD(status, 'PENDING', 'DISETUJUI', 'DITOLAK')") // Utamakan yang PENDING di atas
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact('daftarProposal'));
    }

    // 2. Memproses Keputusan Validasi Proposal (Setuju / Tolak dengan Alasan)
    public function validasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:DISETUJUI,DITOLAK',
            'alasan' => 'required_if:status,DITOLAK|nullable|string|max:255',
        ]);

        $proposal = Proposal::findOrFail($id);

        $proposal->update([
            'status' => $request->status,
            // 💡 Masukkan input 'alasan' dari modal ke kolom 'catatan_admin' di database
            'catatan_admin' => $request->status === 'DITOLAK' ? $request->alasan : null
        ]);

        return redirect()->back()->with('sukses', 'Status berkas proposal berhasil diperbarui!');
    }

    // 3. Menampilkan Halaman Rekap Klaim Poin Manual
    public function rekapPoin()
    {
        $daftarPoinManual = RiwayatPoin::with(['user', 'organisasi'])
            ->orderByRaw("FIELD(status, 'PENDING', 'DISETUJUI', 'DITOLAK')")
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.rekap_poin', compact('daftarPoinManual'));
    }

    // 4. Memproses Eksekusi Klaim Poin Manual (ACC / Tolak)
    public function verifikasiPoinManual(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:DISETUJUI,DITOLAK',
        ]);

        $riwayatPoin = RiwayatPoin::findOrFail($id);
        $riwayatPoin->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('sukses', 'Klaim poin manual mahasiswa berhasil diverifikasi!');
    }
}

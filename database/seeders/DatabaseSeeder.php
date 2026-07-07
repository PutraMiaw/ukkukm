<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Organisasi;
use App\Models\AnggotaOrganisasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Induk Organisasi Kampus
        $pataka = Organisasi::create([
            'nama_organisasi' => 'PATAKA',
            'tipe' => 'UKK',
            'deskripsi' => 'Pasukan Tanda Kehormatan Politeknik Gajah Tunggal.'
        ]);

        $futsal = Organisasi::create([
            'nama_organisasi' => 'FUTSAL',
            'tipe' => 'UKM',
            'deskripsi' => 'Unit Kegiatan Mahasiswa Olahraga Futsal.'
        ]);

        // 2. Buat User Aktor: Admin BAAK (Tanpa NIM)
        User::create([
            'nama' => 'Admin Kemahasiswaan BAAK',
            'nim' => null,
            'email' => 'admin.baak@pgt.ac.id',
            'password' => Hash::make('password123'),
        ]);

        // 3. Buat User Aktor: Pengurus (Tangguh)
        $userPengurus = User::create([
            'nama' => 'Tangguh Putra Mahardika',
            'nim' => '2404028',
            'email' => 'tangguh@student.pgt.ac.id',
            'password' => Hash::make('password123'),
        ]);

        // 4. Buat User Aktor: Anggota Biasa (Tia)
        $userAnggota = User::create([
            'nama' => 'Tia Puspitasari',
            'nim' => '2404029',
            'email' => 'tia@student.pgt.ac.id',
            'password' => Hash::make('password123'),
        ]);

        // 5. Hubungkan User ke Organisasi (Isi Tabel Pivot Jabatan)
        // Tangguh diset sebagai Pengurus Aktif di PATAKA
        AnggotaOrganisasi::create([
            'user_id' => $userPengurus->id,
            'organisasi_id' => $pataka->id,
            'role' => 'Pengurus',
            'nama_jabatan' => 'Ketua Umum',
            'status_keanggotaan' => 'Aktif'
        ]);

        // Tia diset sebagai Anggota Biasa di PATAKA
        AnggotaOrganisasi::create([
            'user_id' => $userAnggota->id,
            'organisasi_id' => $pataka->id,
            'role' => 'Anggota',
            'nama_jabatan' => 'Anggota Divisi Logistik',
            'status_keanggotaan' => 'Aktif'
        ]);
    }
}

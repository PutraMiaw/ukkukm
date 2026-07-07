<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('anggota_organisasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('organisasi_id')->constrained('organisasi')->onDelete('cascade'); // Diarahkan ke tabel 'organisasi'
            $table->string('role'); // 'Pengurus' atau 'Anggota'
            $table->string('nama_jabatan')->nullable(); // Contoh: 'Ketua Umum'
            $table->string('status_keanggotaan')->default('Aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota_organisasis');
    }
};

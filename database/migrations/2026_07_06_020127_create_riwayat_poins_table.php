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
        Schema::create('riwayat_poin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('organisasi_id')->constrained('organisasi')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('nama_kegiatan');
            $table->integer('jumlah_poin');
            $table->string('keterangan')->nullable();
            $table->enum('status', ['PENDING', 'DISETUJUI', 'DITOLAK'])->default('PENDING'); // 💡 KOLOM BARU
            $table->text('catatan_baak')->nullable(); // 💡 KOLOM BARU
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_poins');
    }
};

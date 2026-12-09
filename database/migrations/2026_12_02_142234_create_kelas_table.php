<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->string('kelas_id', 20)->primary(); // contoh: KLS2026001 atau KLS-N5-01
            $table->string('nama_kelas'); // contoh: Kelas N5 Pagi - A
            $table->string('tingkat', 20); // N5, N4, N3, Kaiwa, Bunka
            $table->string('batch', 50)->nullable(); // contoh: Batch 12
            $table->string('guru_id', 20)->nullable(); // Wali kelas / pengajar utama
            $table->integer('kapasitas')->default(20);
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->string('status', 20)->default('aktif'); // aktif, selesai, nonaktif
            $table->text('catatan')->nullable();
            $table->timestamps();

            // Foreign key ke tabel gurus
            $table->foreign('guru_id')
                ->references('guru_id')
                ->on('gurus')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
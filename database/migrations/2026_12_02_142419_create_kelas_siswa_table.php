<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas_siswa', function (Blueprint $table) {
            $table->id();
            $table->string('kelas_id', 20);
            $table->unsignedBigInteger('siswa_id');
            $table->date('tanggal_gabung')->nullable();
            $table->string('status', 20)->default('aktif'); // aktif, lulus, pindah, keluar
            $table->timestamps();

            // Foreign keys
            $table->foreign('kelas_id')
                ->references('kelas_id')
                ->on('kelas')
                ->cascadeOnDelete();

            $table->foreign('siswa_id')
                ->references('siswa_id')
                ->on('siswas')
                ->cascadeOnDelete();

            // Mencegah siswa yang sama masuk dua kali ke kelas yang sama
            $table->unique(['kelas_id', 'siswa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas_siswa');
    }
};
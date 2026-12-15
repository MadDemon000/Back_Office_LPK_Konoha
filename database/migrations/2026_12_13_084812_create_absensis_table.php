<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('siswa_id');
            $table->date('tanggal_absen');
            $table->string('sesi')->nullable();

            $table->enum('status_kehadiran', [
                'Hadir',
                'Izin',
                'Sakit',
                'Alpha'
            ])->default('Hadir');

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('siswa_id')
                ->references('siswa_id')
                ->on('siswas')
                ->cascadeOnDelete();

            $table->unique(
                ['siswa_id', 'tanggal_absen', 'sesi'],
                'absensis_siswa_tanggal_sesi_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswas', function (Blueprint $table) {
            $table->unsignedBigInteger('siswa_id')->primary();
            $table->string('nama');
            $table->string('email')->unique()->nullable();
            $table->string('no_hp', 25)->nullable();
            $table->text('alamat')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin', 20)->nullable(); // L / P atau Laki-laki / Perempuan
            $table->string('nama_wali')->nullable();
            $table->string('no_hp_wali', 25)->nullable();

            $table->string('tingkat', 10)->default('N5'); // N5, N4, N3
            $table->string('batch')->nullable(); // contoh: Batch 12
            $table->date('tanggal_daftar')->nullable();
            $table->string('status', 20)->default('aktif'); // aktif, lulus, cuti, keluar
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};

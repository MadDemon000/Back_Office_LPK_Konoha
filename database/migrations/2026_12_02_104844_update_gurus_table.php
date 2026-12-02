<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gurus', function (Blueprint $table) {
            $table->string('guru_id', 20)->primary(); // contoh: GRU2026001 atau GRU001
            $table->string('employee_id', 30)->nullable()->unique(); // opsional jika terhubung ke karyawans / users
            $table->string('nama');
            $table->string('email')->unique()->nullable();
            $table->string('no_hp', 25)->nullable();
            $table->text('alamat')->nullable();
            $table->string('kelas_keahlian', 50); // contoh: N5, N4, N3, Kaiwa, Bunka / Magang
            $table->string('jenis_kelamin', 20)->nullable(); // Laki-laki / Perempuan
            $table->date('tanggal_masuk')->nullable();
            $table->string('status', 20)->default('aktif'); // aktif, cuti, nonaktif
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gurus');
    }
};  
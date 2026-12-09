<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id('jadwal_id');
            $table->string('kelas_id', 20);
            $table->string('guru_id', 20)->nullable(); // Pengajar sesi (bisa beda dari wali kelas)
            $table->string('hari', 15); // Senin, Selasa, Rabu, Kamis, Jumat, Sabtu
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('ruangan', 50)->nullable(); // contoh: Ruang Sakura 1, Zoom
            $table->string('materi_fokus', 100)->nullable(); // contoh: Bunpou, Kanji, Choukai, Kaiwa
            $table->string('status', 20)->default('aktif'); // aktif, libur, selesai
            $table->timestamps();

            // Foreign keys
            $table->foreign('kelas_id')
                ->references('kelas_id')
                ->on('kelas')
                ->cascadeOnDelete();

            $table->foreign('guru_id')
                ->references('guru_id')
                ->on('gurus')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
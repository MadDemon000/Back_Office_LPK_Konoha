<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan semua id_siswa berisi angka
        $dataTidakValid = DB::table('sertifikasis')
            ->whereRaw("id_siswa NOT REGEXP '^[0-9]+$'")
            ->exists();

        if ($dataTidakValid) {
            throw new Exception(
                'Ada id_siswa yang bukan angka. Periksa data sertifikasi terlebih dahulu.'
            );
        }

        // Pastikan semua ID siswa tersedia di tabel siswas
        $siswaTidakDitemukan = DB::table('sertifikasis')
            ->leftJoin('siswas', DB::raw('CAST(sertifikasis.id_siswa AS UNSIGNED)'), '=', 'siswas.siswa_id')
            ->whereNull('siswas.siswa_id')
            ->exists();

        if ($siswaTidakDitemukan) {
            throw new Exception(
                'Ada id_siswa yang tidak ditemukan di tabel siswas.'
            );
        }

        // Ubah tipe id_siswa menjadi unsignedBigInteger
        Schema::table('sertifikasis', function (Blueprint $table) {
            $table->unsignedBigInteger('id_siswa')->change();
        });

        // Hubungkan dengan tabel siswas
        Schema::table('sertifikasis', function (Blueprint $table) {
            $table->foreign('id_siswa')
                ->references('siswa_id')
                ->on('siswas')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sertifikasis', function (Blueprint $table) {
            $table->dropForeign(['id_siswa']);
        });

        Schema::table('sertifikasis', function (Blueprint $table) {
            $table->string('id_siswa')->change();
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus foreign key sementara
        Schema::table('nilais', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
        });

        // Hapus unique lama dan tambahkan kolom bulan
        Schema::table('nilais', function (Blueprint $table) {
            $table->dropUnique('nilais_siswa_id_unique');

            $table->unsignedTinyInteger('bulan')
                ->default(1)
                ->after('siswa_id');
        });

        // Buat unique gabungan siswa dan bulan
        Schema::table('nilais', function (Blueprint $table) {
            $table->unique(['siswa_id', 'bulan']);
        });

        // Pasang kembali foreign key
        Schema::table('nilais', function (Blueprint $table) {
            $table->foreign('siswa_id')
                ->references('siswa_id')
                ->on('siswas')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('nilais', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
            $table->dropUnique(['siswa_id', 'bulan']);
            $table->dropColumn('bulan');
            $table->unique('siswa_id');
        });

        Schema::table('nilais', function (Blueprint $table) {
            $table->foreign('siswa_id')
                ->references('siswa_id')
                ->on('siswas')
                ->onDelete('cascade');
        });
    }
};

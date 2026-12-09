<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sertifikasis', function (Blueprint $table) {
            $table->renameColumn('id', 'id_sertifikat');
            $table->renameColumn('siswa_id', 'id_siswa');

            $table->string('nama')->nullable();
            $table->string('tingkat')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sertifikasis', function (Blueprint $table) {
            $table->dropColumn(['nama', 'tingkat']);

            $table->renameColumn('id_siswa', 'siswa_id');
            $table->renameColumn('id_sertifikat', 'id');
        });
    }
};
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
        Schema::create('absensis', function (Blueprint $table) {
            $table->id('absensi_id');
            $table->unsignedBigInteger('jadwal_d_id');
            $table->unsignedBigInteger('siswa_id');
            $table->date('tgl');
            $table->string('kehadiran', 20);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('jadwal_d_id')->references('jadwal_d_id')->on('jadwal_details')->onDelete('cascade');
            $table->foreign('siswa_id')->references('siswa_id')->on('siswas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};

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
        Schema::create('riwayat_tingkats', function (Blueprint $table) {
            $table->id('riwayat_id');
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('tingkat_id');
            $table->date('tgl_mulai');
            $table->date('tgl_lulus')->nullable();
            $table->string('status', 20);
            $table->timestamps();

            $table->foreign('siswa_id')->references('siswa_id')->on('siswas')->onDelete('restrict');
            $table->foreign('tingkat_id')->references('tingkat_id')->on('tingkat_bahasas')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_tingkats');
    }
};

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
        Schema::create('nilais', function (Blueprint $table) {
            $table->id('nilai_id');
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('tingkat_id');
            $table->decimal('kosakata', 5, 2)->nullable();
            $table->decimal('kanji', 5, 2)->nullable();
            $table->decimal('tata_bahasa', 5, 2)->nullable();
            $table->decimal('membaca', 5, 2)->nullable();
            $table->decimal('mendengar', 5, 2)->nullable();
            $table->text('catatan')->nullable();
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
        Schema::dropIfExists('nilais');
    }
};

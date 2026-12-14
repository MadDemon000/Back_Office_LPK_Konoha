<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('siswa_id')->unique();

            $table->unsignedTinyInteger('nilai_tata_bahasa')->default(0);
            $table->unsignedTinyInteger('nilai_kanji')->default(0);
            $table->unsignedTinyInteger('nilai_pendengaran')->default(0);
            $table->unsignedTinyInteger('nilai_percakapan')->default(0);

            $table->decimal('rata_rata', 5, 2)->default(0);
            $table->string('status')->default('Belum Dinilai');
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('siswa_id')
                ->references('siswa_id')
                ->on('siswas')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};

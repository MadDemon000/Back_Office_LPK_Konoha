<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_absens', function (Blueprint $table) {
            $table->id();
            $table->string('nis', 30)->unique();
            $table->string('nama', 120);
            $table->unsignedTinyInteger('bunpou')->default(0);
            $table->unsignedTinyInteger('kanji_goi')->default(0);
            $table->unsignedTinyInteger('choukai')->default(0);
            $table->unsignedTinyInteger('kaiwa')->default(0);
            $table->enum('status_hari_ini', ['H', 'I', 'S', 'A'])->default('H');
            $table->unsignedSmallInteger('total_hadir')->default(0);
            $table->unsignedSmallInteger('total_pertemuan')->default(0);
            $table->string('catatan_sensei')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_absens');
    }
};

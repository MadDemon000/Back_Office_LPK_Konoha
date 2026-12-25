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
        Schema::create('siswas', function (Blueprint $table) {
            $table->id('siswa_id');
            $table->unsignedBigInteger('tingkat_id')->nullable();
            $table->string('nama', 100);
            $table->string('email', 150)->unique()->nullable();
            $table->string('no_hp', 20);
            $table->text('alamat')->nullable();
            $table->string('tempat_lahir', 50)->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->enum('gender', ['L', 'P']);
            $table->string('nama_wali', 100)->nullable();
            $table->string('no_hp_wali', 20)->nullable();
            $table->timestamps();

            $table->foreign('tingkat_id')->references('tingkat_id')->on('tingkat_bahasas')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};

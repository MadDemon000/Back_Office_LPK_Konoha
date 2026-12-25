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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('jenis_pembayaran_id');
            $table->string('kode_transaksi', 50)->index();
            $table->string('periode', 50)->nullable();
            $table->decimal('nominal', 12, 2);
            $table->string('metode_pembayaran', 30);
            $table->string('status', 20);
            $table->dateTime('tgl_pembayaran');
            $table->timestamps();

            $table->foreign('siswa_id')->references('siswa_id')->on('siswas')->onDelete('restrict');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('restrict');
            $table->foreign('jenis_pembayaran_id')->references('jenis_pembayaran_id')->on('jenis_pembayarans')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

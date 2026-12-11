<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            // ID seperti guru_id: PAY2026001, PAY2026002, ...
            $table->string('pembayaran_id', 20)->primary();

            // PENTING: samakan tipe kolom ini dengan siswas.siswa_id di migration siswa kamu.
            // Contoh: jika siswa_id bertipe string, ganti menjadi $table->string('siswa_id', 20);
            $table->unsignedBigInteger('siswa_id');

            $table->string('jenis_pembayaran', 30);          // pendaftaran, spp, ujian, buku, seragam, lainnya
            $table->string('periode', 50)->nullable();       // contoh: "Januari 2026"

            $table->unsignedBigInteger('jumlah_tagihan');    // dalam rupiah
            $table->unsignedBigInteger('jumlah_bayar')->default(0);

            $table->date('tanggal_jatuh_tempo')->nullable();
            $table->date('tanggal_bayar')->nullable();

            $table->string('metode_pembayaran', 20)->nullable(); // tunai, transfer, qris, ewallet
            $table->string('bukti_pembayaran')->nullable();      // path file bukti

            $table->enum('status', ['belum_bayar', 'sebagian', 'lunas'])->default('belum_bayar');
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->foreign('siswa_id')
                ->references('siswa_id')->on('siswas')
                ->cascadeOnUpdate()
                ->restrictOnDelete(); // siswa yang punya riwayat pembayaran tidak bisa terhapus tanpa sengaja
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
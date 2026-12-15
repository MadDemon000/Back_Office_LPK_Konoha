
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pembayarans', function (Blueprint $table) {
            $table->id('detail_pembayaran_id');

            $table->string('pembayaran_id', 20);

            $table->unsignedBigInteger('jumlah_bayar');

            $table->date('tanggal_bayar');

            $table->string('metode_pembayaran', 20)->nullable();

            $table->string('bukti_pembayaran')->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('pembayaran_id')
                ->references('pembayaran_id')
                ->on('pembayarans')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pembayarans');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_penjualan', function (Blueprint $table) {
            $table->id('id_penjualan');
            $table->foreignId('id_sekolah')->constrained('tb_sekolah', 'id_sekolah')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('id_user')->constrained('tb_user', 'id_user')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('id_pelanggan')->nullable()->constrained('tb_pelanggan', 'id_pelanggan')->onUpdate('cascade')->onDelete('restrict');
            $table->string('nomor_faktur')->unique();
            $table->date('tanggal_penjualan');
            $table->decimal('total_penjualan', 14, 2)->default(0);
            $table->decimal('diskon', 14, 2)->default(0);
            $table->decimal('pajak', 14, 2)->default(0);
            $table->decimal('grand_total', 14, 2)->default(0);
            $table->enum('metode_pembayaran', ['tunai', 'transfer', 'kartu_kredit', 'cek']);
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes('deleted_at', precision: 0);
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->boolean('is_delete')->default(false);
            $table->timestamps();

            $table->index('id_sekolah');
            $table->index('nomor_faktur');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_penjualan');
    }
};

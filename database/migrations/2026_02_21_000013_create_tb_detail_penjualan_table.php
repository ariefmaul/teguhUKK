<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_detail_penjualan', function (Blueprint $table) {
            $table->id('id_detail_penjualan');
            $table->foreignId('id_penjualan')->constrained('tb_penjualan', 'id_penjualan')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('id_barang')->constrained('tb_barang', 'id_barang')->onUpdate('cascade')->onDelete('restrict');
            $table->bigInteger('jumlah');
            $table->decimal('harga_satuan', 14, 2);
            $table->decimal('diskon', 14, 2)->default(0);
            $table->decimal('subtotal', 14, 2);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes('deleted_at', precision: 0);
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->boolean('is_delete')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_detail_penjualan');
    }
};

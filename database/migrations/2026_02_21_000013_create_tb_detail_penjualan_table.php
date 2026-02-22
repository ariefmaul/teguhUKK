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
            $table->foreignId('id_penjualan')->constrained('tb_penjualan', 'id_penjualan')->onUpdate('cascade')->onDelete('cascade')->nullable();
            $table->foreignId('id_barang')->constrained('tb_barang', 'id_barang')->onUpdate('cascade')->onDelete('restrict')->nullable();
            $table->bigInteger('jumlah_barang')->nullable();
            $table->decimal('harga_beli', 12, 2);
            $table->decimal('harga_jual', 12, 2);
            $table->enum('diskon_tipe', ['persen', 'nominal']);
            $table->decimal('diskon_nilai', 12, 2)->default(0);
            $table->decimal('diskon_nominal', 12, 2)->default(0);
            $table->decimal('subtotal', 14, 2);
                   $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_detail_penjualan');
    }
};

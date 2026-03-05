<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_barang', function (Blueprint $table) {
            $table->id('id_barang');
            $table->foreignId('id_sekolah')->constrained('tb_sekolah', 'id_sekolah')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('id_kategori')->constrained('tb_kategori', 'id_kategori')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('id_supplier')->constrained('tb_supplier', 'id_supplier')->onUpdate('cascade')->onDelete('restrict');
            $table->string('barcode')->unique();
            $table->string('nama_barang');
            $table->decimal('harga_beli', 14, 2);
            $table->decimal('harga_jual', 14, 2);
            $table->bigInteger('stok')->default(0);
            $table->string('satuan')->nullable();
            $table->string('diskon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes('deleted_at', precision: 0);
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->boolean('is_delete')->default(false);
            $table->timestamps();

            $table->index('id_sekolah');
            $table->index('barcode');
            $table->unique(['id_sekolah', 'barcode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_barang');
    }
};

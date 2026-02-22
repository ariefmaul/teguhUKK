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
            $table->foreignId('id_sekolah')->constrained('tb_sekolah', 'id_sekolah')->onUpdate('cascade')->onDelete('restrict')->nullable();
            $table->foreignId('id_user')->constrained('tb_user', 'id_user')->onUpdate('cascade')->onDelete('restrict')->nullable();
            $table->foreignId('id_pelanggan')->nullable()->constrained('tb_pelanggan', 'id_pelanggan')->onUpdate('cascade')->onDelete('restrict')->nullable();

            $table->decimal('total_faktur', 14, 2)->default(0)->nullable();
            $table->decimal('total_bayar', 14, 2)->default(0)->nullable();
            $table->decimal('kembalian', 14, 2)->default(0);
            $table->enum('status_pembayaran', ['draft', 'selesai']);
            $table->enum('jenis_transaksi', ['tunai', 'transfer', 'kartu_kredit', 'cek']);
           $table->string('cara_bayar')->nullable();
           $table->string('note')->nullable();
            $table->date('tanggal_penjualan');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes('deleted_at', precision: 0);
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->boolean('is_delete')->default(false);
            $table->timestamps();

            $table->index('id_sekolah');
           
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_penjualan');
    }
};

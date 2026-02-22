<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pembelian', function (Blueprint $table) {
            $table->id('id_pembelian');
            $table->foreignId('id_sekolah')->constrained('tb_sekolah', 'id_sekolah')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('id_supplier')->constrained('tb_supplier', 'id_supplier')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('id_user')->constrained('tb_user', 'id_user')->onUpdate('cascade')->onDelete('restrict');
            $table->string('nomor_faktur')->unique();
            $table->date('tanggal_pembelian');
            $table->decimal('total_pembelian', 14, 2)->default(0);
            $table->enum('status', ['draft', 'selesai']);
            $table->enum('jenis_transaksi', ['tunai', 'kredit']);
            $table->string('cara_bayar')->nullable();
            $table->text('note')->nullable();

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
        Schema::dropIfExists('tb_pembelian');
    }
};

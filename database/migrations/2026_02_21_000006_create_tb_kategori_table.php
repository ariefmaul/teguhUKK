<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kategori', function (Blueprint $table) {
            $table->id('id_kategori');
            // $table->foreignId('id_sekolah')->constrained('tb_sekolah', 'id_sekolah')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('id_kelompok_kategori')->constrained('tb_kelompok_kategori', 'id_kelompok_kategori')->onUpdate('cascade')->onDelete('restrict');
            $table->string('nama_kategori');
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes('deleted_at', precision: 0);
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->boolean('is_delete')->default(false);
            $table->timestamps();

            // $table->index('id_sekolah');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kategori');
    }
};

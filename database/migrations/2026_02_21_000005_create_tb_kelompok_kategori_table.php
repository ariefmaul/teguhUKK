<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kelompok_kategori', function (Blueprint $table) {
            $table->id('id_kelompok_kategori');
            $table->foreignId('id_sekolah')->constrained('tb_sekolah', 'id_sekolah')->onUpdate('cascade')->onDelete('restrict');
            $table->string('nama');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index('id_sekolah');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kelompok_kategori');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pelanggan', function (Blueprint $table) {
            $table->id('id_pelanggan');
            $table->foreignId('id_sekolah')->constrained('tb_sekolah', 'id_sekolah')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('id_kelompok_pelanggan')->constrained('tb_kelompok_pelanggan', 'id_kelompok_pelanggan')->onUpdate('cascade')->onDelete('restrict');
            $table->string('nama_pelanggan');
            $table->string('no_identitas')->nullable();
            $table->string('no_telepon')->nullable();
            $table->text('alamat_pelanggan')->nullable();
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
        Schema::dropIfExists('tb_pelanggan');
    }
};

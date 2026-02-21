<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_user', function (Blueprint $table) {
            $table->id('id_user');
            $table->foreignId('id_sekolah')->constrained('tb_sekolah', 'id_sekolah')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('id_role')->constrained('roles', 'id_role')->onUpdate('cascade')->onDelete('restrict');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('nama_lengkap');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes('deleted_at', precision: 0);
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->boolean('is_delete')->default(false);
            $table->timestamps();
            
            $table->index('id_sekolah');
            $table->unique(['id_sekolah', 'username']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_user');
    }
};

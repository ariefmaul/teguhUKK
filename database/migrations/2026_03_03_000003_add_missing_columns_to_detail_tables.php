<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_detail_pembelian', function (Blueprint $table) {
            // soft delete column used by the model
            if (!Schema::hasColumn('tb_detail_pembelian', 'deleted_at')) {
                $table->softDeletes()->after('subtotal');
            }

            // extra bookkeeping fields that the model expects
            if (!Schema::hasColumn('tb_detail_pembelian', 'is_delete')) {
                $table->boolean('is_delete')->default(false)->after('deleted_at');
            }

            if (!Schema::hasColumn('tb_detail_pembelian', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('is_delete');
            }

            if (!Schema::hasColumn('tb_detail_pembelian', 'deleted_by')) {
                $table->unsignedBigInteger('deleted_by')->nullable()->after('created_by');
            }
        });

        Schema::table('tb_detail_penjualan', function (Blueprint $table) {
            if (!Schema::hasColumn('tb_detail_penjualan', 'deleted_at')) {
                $table->softDeletes()->after('subtotal');
            }

            if (!Schema::hasColumn('tb_detail_penjualan', 'is_delete')) {
                $table->boolean('is_delete')->default(false)->after('deleted_at');
            }

            if (!Schema::hasColumn('tb_detail_penjualan', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('is_delete');
            }

            if (!Schema::hasColumn('tb_detail_penjualan', 'deleted_by')) {
                $table->unsignedBigInteger('deleted_by')->nullable()->after('created_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tb_detail_pembelian', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['is_delete', 'created_by', 'deleted_by']);
        });

        Schema::table('tb_detail_penjualan', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['is_delete', 'created_by', 'deleted_by']);
        });
    }
};

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\TenantScope;

class Penjualan extends Model
{
    use SoftDeletes, TenantScope;

    protected $table = 'tb_penjualan';
    protected $primaryKey = 'id_penjualan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_sekolah',
        'id_user',
        'id_pelanggan',
        'nomor_faktur',
        'tanggal_penjualan',
        'total_penjualan',
        'diskon',
        'pajak',
        'grand_total',
        'metode_pembayaran',
        'keterangan',
        'created_by',
        'deleted_by',
        'is_delete',
    ];

    protected $casts = [
        'total_penjualan' => 'decimal:2',
        'diskon' => 'decimal:2',
        'pajak' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'tanggal_penjualan' => 'date',
        'is_delete' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah', 'id_sekolah');
    }

    public function user()
    {
        // users table uses `id` as primary key, not `id_user`
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function detailPenjualans()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan', 'id_penjualan');
    }
}

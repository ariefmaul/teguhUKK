<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\TenantScope;

class Pembelian extends Model
{
    use SoftDeletes, TenantScope;

    protected $table = 'tb_pembelian';
    protected $primaryKey = 'id_pembelian';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_sekolah',
        'id_supplier',
        'id_user',
        'nomor_faktur',
        'tanggal_pembelian',
        'total_pembelian',
        'keterangan',
        'created_by',
        'deleted_by',
        'is_delete',
    ];

    protected $casts = [
        'total_pembelian' => 'decimal:2',
        'tanggal_pembelian' => 'date',
        'is_delete' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah', 'id_sekolah');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function detailPembelians()
    {
        return $this->hasMany(DetailPembelian::class, 'id_pembelian', 'id_pembelian');
    }
}

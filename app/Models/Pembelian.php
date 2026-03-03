<?php

namespace App\Models;

use App\Traits\TenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'status',
        'jenis_transaksi',
        'cara_bayar',
        'note',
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
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function details()
    {
        return $this->hasMany(DetailPembelian::class, 'id_pembelian');
    }
}

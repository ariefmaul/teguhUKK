<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailPembelian extends Model
{
    use SoftDeletes;

    protected $table = 'tb_detail_pembelian';

    protected $primaryKey = 'id_detail_pembelian';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'id_pembelian',
        'id_barang',
        'satuan',
        'jumlah',
        'harga_beli',
        'subtotal',
        'created_by',
        'deleted_by',
        'is_delete',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'is_delete' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class, 'id_pembelian', 'id_pembelian');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}

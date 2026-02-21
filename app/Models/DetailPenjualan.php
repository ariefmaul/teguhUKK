<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailPenjualan extends Model
{
    use SoftDeletes;

    protected $table = 'tb_detail_penjualan';
    protected $primaryKey = 'id_detail_penjualan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_penjualan',
        'id_barang',
        'jumlah',
        'harga_satuan',
        'diskon',
        'subtotal',
        'created_by',
        'deleted_by',
        'is_delete',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'diskon' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'is_delete' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan', 'id_penjualan');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}

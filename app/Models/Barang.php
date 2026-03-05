<?php

namespace App\Models;

use App\Traits\TenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use SoftDeletes, TenantScope;

    protected $table = 'tb_barang';

    protected $primaryKey = 'id_barang';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'id_sekolah',
        'id_kategori',
        'barcode',
        'nama_barang',
        'id_supplier',
        'id_sekolah',
        'harga_beli',
        'harga_jual',
        'stok',
        'satuan',
        'diskon',
        'is_active',
        'created_by',
        'deleted_by',
        'is_delete',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'diskon' => 'decimal:2',
        'is_active' => 'boolean',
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

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function detailPembelians()
    {
        return $this->hasMany(DetailPembelian::class, 'id_barang', 'id_barang');
    }

    public function detailPenjualans()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_barang', 'id_barang');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by', 'id');
    }
}

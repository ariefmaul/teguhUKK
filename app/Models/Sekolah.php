<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $table = 'tb_sekolah';
    protected $primaryKey = 'id_sekolah';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'kode_sekolah',
        'nama_sekolah',
        'alamat_sekolah',
        'website',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'id_sekolah', 'id_sekolah');
    }

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'id_sekolah', 'id_sekolah');
    }

    public function suppliers()
    {
        return $this->hasMany(Supplier::class, 'id_sekolah', 'id_sekolah');
    }

    public function pelanggans()
    {
        return $this->hasMany(Pelanggan::class, 'id_sekolah', 'id_sekolah');
    }

    public function pembelians()
    {
        return $this->hasMany(Pembelian::class, 'id_sekolah', 'id_sekolah');
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'id_sekolah', 'id_sekolah');
    }

    public function kelompokKategoris()
    {
        return $this->hasMany(KelompokKategori::class, 'id_sekolah', 'id_sekolah');
    }

    public function kelompokPelanggans()
    {
        return $this->hasMany(KelompokPelanggan::class, 'id_sekolah', 'id_sekolah');
    }
}

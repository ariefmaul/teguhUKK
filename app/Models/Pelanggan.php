<?php

namespace App\Models;

use App\Traits\TenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pelanggan extends Model
{
    use SoftDeletes, TenantScope;

    protected $table = 'tb_pelanggan';

    protected $primaryKey = 'id_pelanggan';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        // 'id_sekolah',
        'id_kelompok_pelanggan',
        'nama_pelanggan',
        'no_identitas',
        'no_telepon',
        'alamat_pelanggan',
        'created_by',
        'deleted_by',
        'is_delete',
    ];

    protected $casts = [
        'is_delete' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    // public function sekolah()
    // {
    //     return $this->belongsTo(Sekolah::class, 'id_sekolah', 'id_sekolah');
    // }

    public function kelompokPelanggan()
    {
        return $this->belongsTo(KelompokPelanggan::class, 'id_kelompok_pelanggan', 'id_kelompok_pelanggan');
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by', 'id');
    }
}

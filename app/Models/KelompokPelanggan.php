<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KelompokPelanggan extends Model
{
    use SoftDeletes;

    protected $table = 'tb_kelompok_pelanggan';
    protected $primaryKey = 'id_kelompok_pelanggan';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_sekolah',
        'nama',
        'diskon',
        'created_by',
        'deleted_by',
        'is_delete',
    ];

    protected $casts = [
        'diskon' => 'decimal:2',
        'is_delete' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah', 'id_sekolah');
    }

    public function pelanggans()
    {
        return $this->hasMany(Pelanggan::class, 'id_kelompok_pelanggan', 'id_kelompok_pelanggan');
    }
}

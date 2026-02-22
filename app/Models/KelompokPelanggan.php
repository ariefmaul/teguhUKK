<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelompokPelanggan extends Model
{
    protected $table = 'tb_kelompok_pelanggan';

    protected $primaryKey = 'id_kelompok_pelanggan';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'id_sekolah',
        'nama',

    ];

    protected $casts = [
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

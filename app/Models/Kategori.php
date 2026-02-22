<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kategori extends Model
{
    use SoftDeletes;

    protected $table = 'tb_kategori';

    protected $primaryKey = 'id_kategori';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        // 'id_sekolah',
        'id_kelompok_kategori',
        'nama_kategori',
        'keterangan',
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

    public function kelompokKategori()
    {
        return $this->belongsTo(KelompokKategori::class, 'id_kelompok_kategori', 'id_kelompok_kategori');
    }

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'id_kategori', 'id_kategori');
    }
}

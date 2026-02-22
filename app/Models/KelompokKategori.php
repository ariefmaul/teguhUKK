<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelompokKategori extends Model
{
    protected $table = 'tb_kelompok_kategori';

    protected $primaryKey = 'id_kelompok_kategori';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'id_sekolah',
        'nama',
        'keterangan',
        'created_by',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah', 'id_sekolah');
    }

    public function kategoris()
    {
        return $this->hasMany(Kategori::class, 'id_kelompok_kategori', 'id_kelompok_kategori');
    }
}

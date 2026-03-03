<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'id_sekolah',
        'id_role',
        'name',
        'email',
        'username',
        'nama_lengkap',
        'password',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_delete',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_delete' => 'boolean',
        'deleted_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah', 'id_sekolah');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }

    public function hasRole($role)
    {
        return $this->role && $this->role->nama_role === $role;
    }

    public function pembelians()
    {
        return $this->hasMany(Pembelian::class, 'id_user', 'id_user');
    }

    public function penjualans()
    {
        // foreign key on penjualan is id_user, local key on users table is id
        return $this->hasMany(Penjualan::class, 'id_user', 'id');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}

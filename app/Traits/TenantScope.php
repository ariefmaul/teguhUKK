<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait TenantScope
{
    protected static function booted(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (auth()->check()) {
                $user = auth()->user();

                if ($user->role->nama_role !== 'super_admin') {
                    $builder->where('id_sekolah', $user->id_sekolah);
                }
            }
        });
    }
}

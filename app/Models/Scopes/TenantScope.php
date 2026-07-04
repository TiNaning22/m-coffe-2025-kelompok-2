<?php

namespace App\Models\Scopes;

use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Global Scope yang otomatis memfilter query berdasarkan tenant aktif.
 *
 * Hanya aktif saat TenantContext punya tenant dan tidak sedang di-bypass
 * (mis. superadmin, command console, queue). Lihat App\Support\TenantContext.
 */
class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! TenantContext::hasActiveScope()) {
            return;
        }

        $builder->where(
            $model->getQualifiedTenantColumn(),
            TenantContext::id()
        );
    }
}

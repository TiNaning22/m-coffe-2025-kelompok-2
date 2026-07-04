<?php

namespace App\Models\Concerns;

use App\Models\Scopes\TenantScope;
use App\Models\Tenant;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Trait untuk model milik-tenant.
 *
 * - Menerapkan TenantScope (filter tenant_id otomatis pada setiap query).
 * - Mengisi tenant_id otomatis saat membuat record baru (mengikuti tenant aktif).
 * - Menyediakan relasi tenant() dan helper untuk mem-bypass scope.
 */
trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function ($model) {
            if (is_null($model->{$model->getTenantColumn()}) && TenantContext::check()) {
                $model->{$model->getTenantColumn()} = TenantContext::id();
            }
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, $this->getTenantColumn());
    }

    public function getTenantColumn(): string
    {
        return 'tenant_id';
    }

    public function getQualifiedTenantColumn(): string
    {
        return $this->getTable().'.'.$this->getTenantColumn();
    }

    /**
     * Query builder tanpa filter tenant (untuk superadmin / proses lintas-tenant).
     */
    public function scopeWithoutTenantScope(Builder $query): Builder
    {
        return $query->withoutGlobalScope(TenantScope::class);
    }

    /**
     * Query statis tanpa filter tenant, mis. Model::allTenants()->get().
     */
    public static function allTenants(): Builder
    {
        return (new static)->newQueryWithoutScope(new TenantScope());
    }
}

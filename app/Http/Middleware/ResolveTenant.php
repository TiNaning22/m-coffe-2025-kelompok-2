<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Support\TenantContext;
use App\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menetapkan tenant aktif untuk request berdasarkan user yang terautentikasi.
 *
 * WAJIB berjalan SETELAH auth:sanctum.
 *
 * - superadmin (tenant_id null)  -> tidak ada tenant aktif, Global Scope non-aktif (akses lintas tenant).
 * - user tenant                  -> set TenantContext, tolak bila tenant nonaktif/dihapus.
 * - user tenant tanpa tenant_id  -> ditolak (data tidak boleh bocor ke global).
 */
class ResolveTenant
{
    use ApiResponse;

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        // Superadmin platform: tidak terikat tenant.
        if ($user->isSuperAdmin()) {
            TenantContext::clear();

            return $next($request);
        }

        if (is_null($user->tenant_id)) {
            return $this->errorResponse('Akun tidak terhubung ke tenant mana pun.', 403);
        }

        $tenant = Tenant::find($user->tenant_id);

        if (! $tenant) {
            return $this->errorResponse('Tenant tidak ditemukan.', 403);
        }

        if (! $tenant->is_active) {
            return $this->errorResponse('Tenant Anda sedang dinonaktifkan. Hubungi administrator.', 403);
        }

        TenantContext::set($tenant->id);

        return $next($request);
    }
}

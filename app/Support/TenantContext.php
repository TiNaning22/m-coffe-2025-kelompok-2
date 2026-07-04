<?php

namespace App\Support;

/**
 * Menyimpan tenant yang aktif untuk request/proses saat ini.
 *
 * Diisi oleh middleware ResolveTenant setelah auth:sanctum.
 * - Jika ada tenant aktif -> Global Scope memfilter query berdasarkan tenant_id.
 * - Jika kosong (console/queue/superadmin) -> Global Scope non-aktif (akses global).
 *
 * Catatan: state bersifat statis per-proses. Aman untuk PHP-FPM (satu request satu proses).
 * Untuk queue/tes, gunakan clear() / bypass() secara eksplisit bila perlu.
 */
class TenantContext
{
    protected static ?int $tenantId = null;

    /** Saat true, Global Scope diabaikan meski tenantId terisi (mode superadmin/maintenance). */
    protected static bool $bypassed = false;

    public static function set(?int $tenantId): void
    {
        static::$tenantId = $tenantId;
    }

    public static function id(): ?int
    {
        return static::$tenantId;
    }

    public static function check(): bool
    {
        return ! is_null(static::$tenantId);
    }

    public static function clear(): void
    {
        static::$tenantId = null;
        static::$bypassed = false;
    }

    public static function bypass(bool $state = true): void
    {
        static::$bypassed = $state;
    }

    public static function isBypassed(): bool
    {
        return static::$bypassed;
    }

    /**
     * Global Scope hanya aktif bila ada tenant dan tidak sedang di-bypass.
     */
    public static function hasActiveScope(): bool
    {
        return ! static::$bypassed && ! is_null(static::$tenantId);
    }

    /**
     * Jalankan callback tanpa filter tenant, lalu pulihkan state semula.
     */
    public static function runWithoutScope(callable $callback): mixed
    {
        $previous = static::$bypassed;
        static::$bypassed = true;

        try {
            return $callback();
        } finally {
            static::$bypassed = $previous;
        }
    }

    /**
     * Jalankan callback dalam konteks tenant tertentu, lalu pulihkan state semula.
     */
    public static function runAs(?int $tenantId, callable $callback): mixed
    {
        $previousId = static::$tenantId;
        $previousBypass = static::$bypassed;

        static::$tenantId = $tenantId;
        static::$bypassed = false;

        try {
            return $callback();
        } finally {
            static::$tenantId = $previousId;
            static::$bypassed = $previousBypass;
        }
    }
}

#!/bin/bash
# ─────────────────────────────────────────────────────────────────────────────
# start.sh — Container entrypoint untuk Railway deployment
# Dijalankan sekali sebelum supervisord mengambil alih proses
# ─────────────────────────────────────────────────────────────────────────────
set -e

echo ""
echo "=================================================="
echo "  M-Coffee POS — Starting up"
echo "=================================================="

# ── 1. Pastikan direktori storage ada (penting bila volume baru di-mount) ─────
echo "[1/7] Menyiapkan direktori storage..."
mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    public/uploads/products \
    public/uploads/logos \
    public/uploads/qris

chown -R www-data:www-data storage bootstrap/cache public/uploads
chmod -R 755 storage bootstrap/cache

# ── 2. Buat symlink storage:link ──────────────────────────────────────────────
echo "[2/7] Membuat storage symlink..."
php artisan storage:link --force 2>/dev/null || true

# ── 3. Jalankan database migrations ──────────────────────────────────────────
echo "[3/7] Menjalankan migrasi database..."
php artisan migrate --force --no-interaction

# ── 4. Cache konfigurasi, route, view, event ─────────────────────────────────
echo "[4/7] Mengoptimasi aplikasi..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# ── 5. Clear cache lama yang mungkin stale ────────────────────────────────────
echo "[5/7] Membersihkan application cache lama..."
php artisan cache:clear

# ── 6. Periksa health endpoint ────────────────────────────────────────────────
echo "[6/7] Memverifikasi konfigurasi..."
php artisan about --only=Environment 2>/dev/null || true

# ── 7. Mulai supervisord (nginx + php-fpm + queue + scheduler) ───────────────
echo "[7/7] Memulai services (nginx, php-fpm, queue, scheduler)..."
echo ""
echo "  Web server   : http://0.0.0.0:8080"
echo "  Queue driver : ${QUEUE_CONNECTION:-database}"
echo "  Cache store  : ${CACHE_STORE:-database}"
echo "  DB connection: ${DB_CONNECTION:-pgsql}"
echo "  App env      : ${APP_ENV:-production}"
echo ""

exec /usr/bin/supervisord -c /etc/supervisord.conf

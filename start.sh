#!/bin/bash
# ─────────────────────────────────────────────────────────────────────────────
# start.sh — Container entrypoint untuk Railway deployment
# ─────────────────────────────────────────────────────────────────────────────

echo ""
echo "=================================================="
echo "  M-Coffee POS — Starting up"
echo "=================================================="

# ── 1. Pastikan direktori storage ada ────────────────────────────────────────
echo "[1/6] Menyiapkan direktori storage..."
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

# ── 2. Storage symlink ────────────────────────────────────────────────────────
echo "[2/6] Membuat storage symlink..."
php artisan storage:link --force 2>/dev/null || true

# ── 3. Migrasi database (dengan retry untuk cold-start Supabase) ──────────────
echo "[3/6] Menjalankan migrasi database..."
MAX_RETRIES=5
RETRY_DELAY=5
for i in $(seq 1 $MAX_RETRIES); do
    if php artisan migrate --force --no-interaction; then
        echo "  Migrasi berhasil."
        break
    fi
    if [ "$i" -eq "$MAX_RETRIES" ]; then
        echo "  FATAL: Migrasi gagal setelah $MAX_RETRIES percobaan. Periksa konfigurasi database."
        exit 1
    fi
    echo "  Migrasi gagal (percobaan $i/$MAX_RETRIES), coba lagi dalam ${RETRY_DELAY}s..."
    sleep $RETRY_DELAY
done

# ── 4. Cache konfigurasi ──────────────────────────────────────────────────────
# CATATAN: route:cache TIDAK digunakan karena routes/web.php menggunakan closure
# (php artisan route:cache hanya kompatibel dengan controller-based routes)
echo "[4/6] Mengoptimasi aplikasi..."
php artisan config:cache || echo "  Peringatan: config:cache gagal, melanjutkan tanpa cache."
php artisan view:cache   || echo "  Peringatan: view:cache gagal, melanjutkan tanpa cache."
php artisan event:cache  || echo "  Peringatan: event:cache gagal, melanjutkan tanpa cache."

# ── 5. Clear stale cache ──────────────────────────────────────────────────────
echo "[5/6] Membersihkan application cache lama..."
php artisan cache:clear || true

# ── 6. Mulai supervisord ──────────────────────────────────────────────────────
echo "[6/6] Memulai services (nginx, php-fpm, queue, scheduler)..."
echo ""
echo "  Web server   : http://0.0.0.0:8080"
echo "  Queue driver : ${QUEUE_CONNECTION:-database}"
echo "  Cache store  : ${CACHE_STORE:-database}"
echo "  DB connection: ${DB_CONNECTION:-pgsql}"
echo "  App env      : ${APP_ENV:-production}"
echo ""

exec /usr/bin/supervisord -c /etc/supervisord.conf

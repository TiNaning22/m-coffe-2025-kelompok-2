# Analisis & Rencana Multi-Tenant (SaaS) — SaaS POS (M-Coffee)

> Dokumen ini adalah hasil audit menyeluruh **sebelum** implementasi.
> Tidak ada kode yang diubah. Tujuannya: meminta persetujuan atas arah arsitektur
> sebelum eksekusi bertahap.
>
> Tanggal audit: 2026-07-04 · Laravel 12 · Auth: Sanctum token · DB dev: SQLite / prod: MySQL/PgSQL

---

## 1. Ringkasan Kondisi Project Saat Ini

Project ini adalah **backend POS single-company, multi-outlet**. Artinya:

- Saat ini aplikasi mengasumsikan **hanya ada satu perusahaan** (M-Coffee) yang memiliki **banyak outlet/cabang**.
- Isolasi data yang ada saat ini adalah **per-outlet**, bukan per-perusahaan.
- **Tidak ada** entity `tenant`, `company`, atau `organization` sama sekali.
  (Kata "company" yang muncul di kode hanya `company_name` pada `print_templates` sekadar teks struk, bukan entity.)

**Model scoping yang berlaku sekarang:**

- Setiap `User` punya `outlet_id` (boleh `null` → user tsb bisa berpindah/melihat semua outlet, mis. admin pusat).
- `outlets` adalah akar dari data transaksional: `orders`, `inventories`, `cash_registers`, `shifts`, `raw_material_stocks`, dll. semuanya punya `outlet_id`.
- **Data master justru GLOBAL** (dipakai bersama semua outlet): `products`, `categories`, `raw_materials`, `members`. Tabel-tabel ini **tidak punya** `outlet_id` maupun scoping apa pun.

**Konsekuensi untuk SaaS:** Begitu ada perusahaan kedua masuk, **produk, kategori, bahan baku, member, dan outlet mereka akan tercampur** dengan milik M-Coffee, karena semua di-query global tanpa filter perusahaan.

---

## 2. Masalah Utama Terkait Tenant/SaaS

### 2.1 Tidak ada garis pemisah antar perusahaan
Tidak ada kolom/entity yang memisahkan kepemilikan data pada level perusahaan. `outlet_id` hanya memisahkan cabang, bukan client.

### 2.2 Data master bersifat global (risiko kebocoran tertinggi)
`products`, `categories`, `raw_materials`, `members` di-load tanpa filter apa pun. Contoh nyata di kode:

- `ProductController@index` → `Product::with([...])->get()` (semua produk semua perusahaan).
- `CategoryController@index`, `MemberController@index`, `RawMaterialController@index` → pola serupa (global fetch).

### 2.3 Endpoint menerima `outlet_id`/`id` dari URL tanpa verifikasi kepemilikan
Banyak route memakai parameter mentah dari client, mis.:
`/products/outlet/{outletId}`, `/reports/daily-sales/{outlet}`, `/cash-registers/{outlet_id}`,
`/inventory-histories/outlet/{outletId}`, `/adjust-inventory/{outlet_id}`.

Tanpa lapisan tenant, user perusahaan A cukup menebak/iterasi angka `outletId` untuk **membaca data perusahaan B**. Ini adalah **IDOR (Insecure Direct Object Reference)** dan merupakan vektor kebocoran paling berbahaya saat menjadi SaaS.

### 2.4 `sales_forecasts` bahkan tidak per-outlet
Tabel `sales_forecasts` sama sekali tidak punya `outlet_id`, dengan `unique(forecast_date, period_type)`. Dalam mode SaaS, satu baris forecast per tanggal akan **dipakai bersama seluruh perusahaan** — salah total.

### 2.5 Unique constraint bersifat global (akan bentrok antar tenant)
Constraint berikut akan menghalangi dua perusahaan memakai nilai yang sama, atau justru membuat data mereka bertabrakan:

| Tabel | Kolom unik saat ini | Masalah di SaaS |
|---|---|---|
| `users` | `email` (global) | Dua perusahaan tak bisa punya user email sama (perlu keputusan, lihat §3.2) |
| `products` | `barcode` + `deleted_at` | Barcode antar perusahaan bentrok |
| `raw_materials` | `code` (global) | Kode bahan baku antar perusahaan bentrok |
| `raw_material_purchases` | `purchase_number` | Nomor pembelian antar perusahaan bentrok |
| `orders` | `order_number` | Nomor order antar perusahaan bentrok |
| `sales_forecasts` | `(forecast_date, period_type)` | Forecast tercampur antar perusahaan |
| `monthly_reports` | `(outlet_id, report_date)` | Aman via outlet, tapi perlu tenant utk defense-in-depth |

### 2.6 Otentikasi tidak membawa konteks tenant
`AuthController@login` hanya mem-load `outlet` & `lastShift`. Tidak ada penetapan/pengecekan tenant. `/me` mengembalikan permission berbasis role saja. Belum ada peran **platform/super admin** (operator SaaS) vs **company admin** (admin milik client).

### 2.7 Tidak ada middleware/global scope tenant
Tidak ada `ResolveTenant` middleware, tidak ada global scope. Semua isolasi harus dilakukan manual per query — tidak scalable dan rawan lupa.

---

## 3. Rekomendasi Desain Tenant

### 3.1 Strategi tenancy: **Single Database, Row-Level (`tenant_id` discriminator)**

Rekomendasi: **satu database, satu schema, dengan kolom `tenant_id` di setiap tabel milik-tenant**, difilter otomatis oleh Global Scope.

Alasan memilih ini dibanding alternatif:

| Pendekatan | Cocok? | Alasan |
|---|---|---|
| **Row-level `tenant_id` (dipilih)** | ✅ | Paling pas untuk POS multi-outlet yang sudah pakai pola scoping kolom (`outlet_id`). Minim perubahan struktural, 1 DB mudah di-maintain di Railway, migrasi tunggal, reporting lintas-outlet dalam satu tenant tetap gampang. |
| Database-per-tenant | ❌ (untuk saat ini) | Overhead operasional besar (provisioning, migrasi N database, koneksi dinamis). Berlebihan untuk skala awal. Bisa jadi opsi enterprise nanti. |
| Schema-per-tenant | ❌ | Rumit di MySQL, tak sepadan dengan manfaatnya. |

> **Subdomain vs `tenant_id`:** Karena backend ini **API murni dengan token Sanctum**, tenant **tidak perlu** ditentukan dari subdomain untuk keamanan data — cukup dari `tenant_id` milik user yang login. Subdomain (mis. `mcoffee.app.com`) boleh ditambahkan **belakangan** hanya untuk kebutuhan branding/routing frontend, bukan untuk isolasi. **Keputusan: pakai `tenant_id`, subdomain opsional & tidak menghalangi.**

### 3.2 Struktur tabel `tenants`

```
tenants
├── id                    (PK)
├── name                  (nama perusahaan, mis. "M-Coffee")
├── slug                  (unik, mis. "m-coffee" — utk subdomain/URL nanti)
├── subdomain             (nullable, unik — opsional, dipakai nanti)
├── logo                  (nullable)
├── phone / email         (kontak perusahaan)
├── plan                  (nullable enum: free/basic/pro — untuk billing nanti)
├── is_active             (boolean, default true — utk suspend tenant)
├── trial_ends_at         (nullable — opsional billing)
├── timestamps
└── softDeletes
```

**Keputusan penamaan:** gunakan **`tenant_id`** (bukan `company_id`) sebagai nama kolom FK agar netral dan konsisten dengan konsep SaaS. Tabelnya `tenants`.

### 3.3 Relasi tenant ↔ user/outlet/data

```
Tenant (1) ──< Outlet (N)
Tenant (1) ──< User (N)          ← user.tenant_id
Tenant (1) ──< Product / Category / RawMaterial / Member (N)   ← master jadi per-tenant
Outlet (1) ──< Order / Inventory / CashRegister / Shift ...    ← tetap seperti sekarang
```

- Setiap `User` menunjuk **satu** `tenant_id`.
- Setiap `Outlet` menunjuk **satu** `tenant_id`.
- Data master (`products`, `categories`, `raw_materials`, `members`) menjadi **milik tenant**, tidak lagi global.
- Data transaksional mewarisi tenant lewat outlet, **tetapi tetap diberi `tenant_id` denormalized** (lihat §3.9) untuk keamanan & performa.

### 3.4 Menentukan tenant aktif saat login

Alur yang direkomendasikan:

1. User login (`email` + `password`) seperti biasa.
2. Setelah otentikasi sukses, ambil `tenant_id` dari record user.
3. Tolak login bila `tenant->is_active === false` (tenant di-suspend).
4. Simpan tenant aktif ke **request context** melalui middleware `ResolveTenant` di setiap request ber-token (bukan disimpan di token, agar suspend langsung berlaku).
5. `/me` mengembalikan info `tenant` + permission.

### 3.5 Strategi Super Admin (platform admin) vs Company Admin

| Peran | `tenant_id` | Cakupan | Catatan |
|---|---|---|---|
| **Platform / Super Admin** (operator SaaS) | `null` | Lintas semua tenant | Peran BARU. Mengelola tenant (buat/suspend/hapus), billing, monitoring. **Bypass** global scope. |
| **Company Admin** (`admin`) | terisi | Seluruh outlet dalam 1 tenant | Peran `admin` yang sudah ada, kini dibatasi pada tenant-nya. |
| **Supervisor** | terisi | Sesuai aturan sekarang, dalam tenant | Tidak berubah selain kini ter-scope. |
| **Kasir** | terisi | 1 outlet dalam 1 tenant | Tidak berubah selain kini ter-scope. |

> Peran platform admin sebaiknya **peran/level baru** (mis. `role = 'superadmin'` dengan `tenant_id = null`), **terpisah** dari `admin` tenant. Global scope akan otomatis di-*disable* untuk superadmin.

### 3.6 Middleware tenant resolver

`app/Http/Middleware/ResolveTenant.php`:
- Berjalan **setelah** `auth:sanctum`.
- Ambil `user()->tenant_id`; set ke singleton `TenantContext` (atau `app()->instance`).
- Jika user superadmin (`tenant_id = null`) → tidak set tenant, global scope non-aktif.
- Jika tenant tidak aktif → tolak 403.
- Daftarkan alias `tenant` di `bootstrap/app.php`, pasang pada grup `auth:sanctum`.

### 3.7 Global Scope pada model

- `app/Models/Scopes/TenantScope.php` — otomatis menambahkan `where tenant_id = <current>` pada setiap query model milik-tenant.
- `app/Models/Concerns/BelongsToTenant.php` — trait yang: (a) meng-apply `TenantScope`, (b) meng-auto-fill `tenant_id` saat `creating`, (c) menyediakan relasi `tenant()`.
- Superadmin / proses console (queue, seeder, `forecast:generate-sales`) dapat men-*bypass* scope via `Model::withoutTenant()` atau saat tenant context kosong.

### 3.8 Policy / Authorization agar data aman

- Global scope menutup **80%** kebocoran (query Eloquent otomatis ter-filter).
- **Sisa 20% yang WAJIB ditangani manual:** endpoint yang menerima `outletId`/`id` dari URL. Untuk itu:
  - Verifikasi `Outlet::findOrFail($outletId)` **setelah** scope aktif → otomatis 404 jika beda tenant (karena outlet ter-scope tenant).
  - Atau tambahkan Policy/Gate (mis. `OutletPolicy@view`) yang mengecek `outlet->tenant_id === current tenant`.
- Route model binding (`{outlet}`, `{product}`, dll.) otomatis aman **selama** model memakai `BelongsToTenant` dan middleware tenant jalan sebelum binding di-resolve.

### 3.9 Indexing & Performa DB

- Tambahkan index pada **setiap** `tenant_id` yang baru.
- Untuk tabel yang sering difilter kombinasi, gunakan **composite index** yang diawali `tenant_id`, mis. `(tenant_id, outlet_id)` pada `orders`, `(tenant_id, product_id)` pada `inventories`.
- Ubah unique constraint global menjadi **composite dengan `tenant_id`** (lihat §2.5), mis. `unique(tenant_id, order_number)`, `unique(tenant_id, code)`.
- Denormalisasi `tenant_id` ke tabel transaksional (defense-in-depth) **menghindari JOIN** ke outlet hanya untuk memfilter tenant → query lebih ringan saat data membesar.

---

## 4. Daftar Tabel: Klasifikasi Kebutuhan `tenant_id`

### 4.A ✅ Aman / tidak perlu diubah (infrastruktur global)
Tidak menyimpan data bisnis milik tenant.

- `password_reset_tokens`, `sessions`, `personal_access_tokens` (Sanctum), `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`.

### 4.B 🔴 WAJIB ditambah `tenant_id` (entity akar milik tenant)
Ini yang menentukan kepemilikan; harus punya `tenant_id` langsung.

| Tabel | Alasan |
|---|---|
| `outlets` | Cabang adalah milik satu perusahaan. |
| `users` | Staf adalah milik satu perusahaan (superadmin = `null`). |
| `categories` | Kini dari global → per-tenant. |
| `products` | Kini dari global → per-tenant. Ubah unique `barcode` jadi composite. |
| `raw_materials` | Kini dari global → per-tenant. Ubah unique `code` jadi composite. |
| `members` | Pelanggan milik perusahaan. |
| `sales_forecasts` | Saat ini global penuh — paling kritis. Ubah unique jadi `(tenant_id, forecast_date, period_type)`. |

### 4.C 🟡 Ditambah `tenant_id` denormalized (transaksional — turunan outlet)
Secara logis mewarisi tenant via `outlet_id`/relasi, **tetapi direkomendasikan** diberi `tenant_id` untuk keamanan + performa + kemudahan global scope.

- `orders` (+ ubah unique `order_number` → `(tenant_id, order_number)`)
- `order_items` (via `order`)
- `inventories`
- `inventory_histories`
- `shifts`
- `cash_registers`
- `cash_register_transactions`
- `monthly_reports`
- `monthly_inventory_reports`
- `print_templates`
- `product_recipes` (via `product`)
- `raw_material_stocks`
- `raw_material_stock_histories`
- `raw_material_purchases` (+ unique `purchase_number` → composite)
- `raw_material_purchase_items` (via `purchase`)

> Opsi hemat: minimal cukup 4.B saja + andalkan relasi. **Tapi** karena banyak endpoint menerima `outletId` mentah dari URL (§2.3), denormalisasi 4.C sangat disarankan agar filter tenant bisa dipaksakan langsung tanpa JOIN.

### 4.D 🔵 Perlu dicek ulang / keputusan bisnis
- **`users.email` unik global**: Apakah satu email boleh dipakai di dua tenant berbeda?
  - *Rekomendasi:* pertahankan **email unik global** (login lebih sederhana, 1 email = 1 akun). Jika perlu email sama lintas tenant → ubah ke `unique(tenant_id, email)` dan login harus menyertakan tenant. **Default: unik global (tidak diubah).**
- **`members`**: apakah member di-share antar outlet dalam satu tenant? (Saat ini tidak ada `outlet_id`, jadi ya, member milik tenant, di-share antar outlet — ini wajar, biarkan begitu.)
- **Data master lintas-tenant (template)**: apakah ingin ada "master katalog bawaan" yang di-copy ke tenant baru? (Opsional, fase lanjutan — bisa via seeder onboarding.)

---

## 5. Rencana Implementasi Bertahap (Aman, Tidak Breaking)

Prinsip: setiap step bisa di-deploy & di-test terpisah; tidak ada penghapusan data/migrasi lama.

### Step 1 — Audit & mapping tabel ✅ (SELESAI — dokumen ini)

### Step 2 — Buat fondasi tenant
- Migrasi `create_tenants_table`.
- Model `App\Models\Tenant`.
- Seeder `TenantSeeder`: buat **tenant default id=1 "M-Coffee"** (untuk menampung seluruh data lama).

### Step 3 — Tambah `tenant_id` + backfill (non-breaking)
- Migrasi menambahkan `tenant_id` **nullable** ke tabel 4.B lalu 4.C.
- Backfill: seluruh baris lama → `tenant_id = 1`. Untuk tabel transaksional, isi dari `outlet.tenant_id`.
- Setelah backfill, migrasi kedua menjadikan kolom `NOT NULL` + FK + index.
- Ganti unique global → composite (`§2.5`). *(Catatan SQLite: alter unique = drop+recreate index; sudah ada preseden di project, mis. `fix_barcode_unique_constraint`.)*

### Step 4 — Update model & relationship
- Trait `BelongsToTenant` + `TenantScope`.
- Pasang trait pada semua model milik-tenant.
- Tambah relasi `Tenant hasMany ...` dan `... belongsTo Tenant`.

### Step 5 — Middleware tenant context
- `TenantContext` (singleton) + `ResolveTenant` middleware.
- Registrasi alias & pasang di grup `auth:sanctum` (`bootstrap/app.php`).
- Tambah role `superadmin` (bypass scope).

### Step 6 — Global scope / helper query
- Aktifkan global scope via trait.
- Sediakan helper `withoutTenant()` untuk console/queue/superadmin.
- Pastikan command `forecast:generate-sales` & queue jalan per-tenant (loop tenant) atau bypass sesuai konteks.

### Step 7 — Amankan controller/service (tutup IDOR)
- Untuk setiap endpoint ber-`{outletId}`/`{id}` mentah: validasi kepemilikan tenant (via scope `findOrFail` atau Policy).
- Set `tenant_id` otomatis saat create (sudah ditangani trait, tapi verifikasi service yang pakai `DB::` mentah).
- Update `AuthController` login (cek tenant aktif) & `/me` (sertakan tenant).

### Step 8 — Seeder/Factory/Test
- Update semua seeder & factory agar mengisi `tenant_id`.
- Onboarding seeder untuk tenant baru (opsional).

### Step 9 — Validasi isolasi antar tenant
- Feature test: buat 2 tenant, pastikan tenant A **tidak bisa** membaca/meng-query data tenant B (produk, order, outlet, forecast, endpoint `outletId` silang).
- Test superadmin bisa lintas tenant; test tenant suspended ditolak.

---

## 6. File yang Perlu Dibuat / Diubah

### Dibuat baru
```
database/migrations/xxxx_create_tenants_table.php
database/migrations/xxxx_add_tenant_id_to_core_tables.php        (4.B)
database/migrations/xxxx_add_tenant_id_to_transactional_tables.php (4.C)
database/migrations/xxxx_backfill_tenant_id.php                  (data backfill)
database/migrations/xxxx_convert_global_uniques_to_composite.php (§2.5)
app/Models/Tenant.php
app/Models/Concerns/BelongsToTenant.php        (trait)
app/Models/Scopes/TenantScope.php              (global scope)
app/Support/TenantContext.php                  (singleton konteks tenant)
app/Http/Middleware/ResolveTenant.php
database/seeders/TenantSeeder.php
tests/Feature/TenantIsolationTest.php
```

### Diubah
```
bootstrap/app.php                     (alias + grup middleware tenant, role superadmin)
app/Models/User.php                   (BelongsToTenant, relasi tenant, superadmin)
app/Models/Outlet.php                 (BelongsToTenant)
app/Models/Product.php                (BelongsToTenant)
app/Models/Category.php               (BelongsToTenant)
app/Models/RawMaterial.php            (BelongsToTenant)
app/Models/Member.php                 (BelongsToTenant)
app/Models/SalesForecast.php          (BelongsToTenant)
app/Models/{Order,OrderItem,Inventory,InventoryHistory,Shift,CashRegister,
  CashRegisterTransaction,MonthlyReport,MonthlyInventoryReport,PrintTemplate,
  ProductRecipe,RawMaterialStock,RawMaterialStockHistory,RawMaterialPurchase,
  RawMaterialPurchaseItem}.php        (BelongsToTenant denormalized)
app/Http/Controllers/AuthController.php   (login cek tenant, /me sertakan tenant, register set tenant)
app/Http/Middleware/CheckRole.php         (opsional: perlakuan superadmin)
app/Console/Commands (forecast:generate-sales)  (loop/bypass tenant)
database/seeders/*.php                     (isi tenant_id)
database/factories/*.php                   (isi tenant_id)
```

---

## 7. Potensi Risiko & Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| **IDOR via `outletId` di URL** | Kebocoran data lintas tenant | Step 7: validasi kepemilikan + Policy; denormalisasi `tenant_id` (4.C) |
| Backfill salah / kolom `NOT NULL` gagal | Migrasi gagal di prod | Backfill nullable dulu → verifikasi → baru `NOT NULL`; jalankan di staging |
| Alter unique di **SQLite** (dev) | Migrasi error | Pola drop+recreate index (sudah ada preseden di repo); test di SQLite & MySQL |
| Global scope "bocor" ke console/queue/ML command | `forecast:generate-sales` cross-tenant | Bypass eksplisit + loop per-tenant; TenantContext kosong = tidak filter |
| Superadmin tak sengaja ter-scope | Platform admin tak bisa kelola | Bypass scope saat `tenant_id = null` |
| ML microservice tetap global | Rekomendasi/forecast tercampur antar tenant | Fase lanjutan: kirim `tenant_id` ke ML & partisi cache key per-tenant (di luar scope DB ini, tapi WAJIB dicatat) |
| `users.email` unik global membatasi tenant | Client tak bisa pakai email yang sudah dipakai | Keputusan §4.D — default tetap global; ubah composite bila bisnis menuntut |
| Token Sanctum lama pasca-perubahan | User perlu login ulang | Tidak wajib; tenant di-resolve per request dari DB, bukan token |
| Data master lama jadi milik tenant #1 | Perusahaan baru mulai kosong | By design; sediakan seeder onboarding bila perlu katalog awal |

---

## 8. Keputusan yang Butuh Persetujuan Anda

1. **Nama & pendekatan**: pakai `tenants` + kolom `tenant_id`, single-DB row-level. **(rekomendasi)**
2. **Kedalaman `tenant_id`**: denormalisasi ke **semua** tabel transaksional (4.C) demi keamanan/performa — atau minimal hanya entity akar (4.B)?
   - *Rekomendasi: denormalisasi penuh (4.C).*
3. **Super admin**: tambah role baru `superadmin` (`tenant_id = null`) sebagai operator platform? **(rekomendasi: ya)**
4. **`users.email`**: tetap unik global? **(rekomendasi: ya)**
5. **Tanpa package** multi-tenancy (implementasi custom ringan `BelongsToTenant` + `TenantScope`), belum pakai `stancl/tenancy`/`spatie/laravel-multitenancy`? **(rekomendasi: ya, custom dulu — cukup & clean untuk single-DB)**

> Setelah Anda menyetujui poin-poin di atas (atau memberi koreksi), saya akan mulai
> implementasi **Step 2** dan seterusnya secara bertahap, satu step per commit,
> tanpa menghapus data/migrasi lama.
```

# Bukti Pengujian API - MealOrder (Milestone 2)

Dokumen ini disusun dari output Newman pada run terakhir. Berkas mentahnya ada di
`../pengujian_postman/hasil.json`.

## Ringkasan

| Metrik | Hasil |
|---|---|
| Koleksi | MealOrder API - Milestone 2 |
| Request dijalankan | 68 |
| Request gagal | 0 |
| Assertion dijalankan | 88 |
| Assertion gagal | 0 |
| Total durasi | 2,9 detik |
| Rata-rata waktu respons | 29 ms (min 7 ms, maks 423 ms) |

## Lingkungan pengujian

- Server lokal: `php artisan serve` pada `http://127.0.0.1:8000`
- Database: SQLite lokal, dibuat ulang dengan `php artisan migrate:fresh --seed`
- Seeder dev aktif (`MEAL_SEED_CATALOG=true`, `MEAL_SEED_DEV_ACCOUNTS=true`)
- Data awal: 2 akun (admin, customer), 12 produk, 1 jadwal pre-order
- Autentikasi: bearer token Laravel Sanctum
- Alat uji: Newman, dengan collection dan environment di folder `../postman/`

## Hasil per kelompok skenario

| # | Kelompok | Request | Assertion | Gagal |
|---|---|---|---|---|
| 1 | Auth (token) | 7 | 15 | 0 |
| 2 | Public | 9 | 14 | 0 |
| 3 | Customer - pesanan | 9 | 12 | 0 |
| 4 | Admin - CRUD kategori, produk, jadwal | 18 | 19 | 0 |
| 5 | Admin - pesanan dan laporan | 10 | 13 | 0 |
| 6 | RBAC dan akses ditolak | 13 | 13 | 0 |
| 7 | Logout | 2 | 2 | 0 |
| | **Total** | **68** | **88** | **0** |

## Rincian request

### 1. Auth (token)

| Skenario | Endpoint | Status |
|---|---|---|
| Register customer baru | POST /api/register | 201 |
| Register, email sudah dipakai | POST /api/register | 422 |
| Register, role tidak bisa disisipkan (tetap customer) | POST /api/register | 201 |
| Login admin | POST /api/login | 200 |
| Login customer | POST /api/login | 200 |
| Login, password salah | POST /api/login | 401 |
| Login, body kosong | POST /api/login | 422 |

### 2. Public

| Skenario | Endpoint | Status |
|---|---|---|
| Ping | GET /api/ping | 200 |
| Pengaturan (ada delivery_fee) | GET /api/settings | 200 |
| Daftar kategori | GET /api/categories | 200 |
| Katalog tidak kosong | GET /api/catalog | 200 |
| Jadwal pre-order terbuka | GET /api/schedules | 200 |
| Hitung harga | POST /api/quote | 200 |
| Hitung harga, items kosong | POST /api/quote | 422 |
| Method tidak diizinkan | POST /api/ping | 405 |
| Endpoint tidak ada | GET /api/endpoint-tidak-ada | 404 |

### 3. Customer - pesanan

| Skenario | Endpoint | Status |
|---|---|---|
| Profil sendiri (tanpa password) | GET /api/me | 200 |
| Buat pesanan (status awal pending) | POST /api/orders | 201 |
| Daftar pesanan milik sendiri | GET /api/orders | 200 |
| Detail pesanan milik sendiri | GET /api/orders/1 | 200 |
| Items kosong | POST /api/orders | 422 |
| Produk tidak ada | POST /api/orders | 422 |
| Jumlah di atas batas | POST /api/orders | 422 |
| Delivery tanpa alamat | POST /api/orders | 422 |
| Pesanan tidak ditemukan | GET /api/orders/999999 | 404 |

### 4. Admin - CRUD kategori, produk, jadwal

| Skenario | Endpoint | Status |
|---|---|---|
| Kategori: buat | POST /api/admin/categories | 201 |
| Kategori: daftar | GET /api/admin/categories | 200 |
| Kategori: nama kosong | POST /api/admin/categories | 422 |
| Kategori: ubah | PUT /api/admin/categories/6 | 200 |
| Produk: buat | POST /api/admin/products | 201 |
| Produk: harga negatif | POST /api/admin/products | 422 |
| Produk: field image dilarang | POST /api/admin/products | 422 |
| Produk: ubah (harga terbarui) | PUT /api/admin/products/13 | 200 |
| Produk: daftar | GET /api/admin/products | 200 |
| Kategori: hapus saat masih dipakai produk | DELETE /api/admin/categories/6 | 409 |
| Jadwal: buat | POST /api/admin/schedules | 201 |
| Jadwal: end_at sebelum start_at | POST /api/admin/schedules | 422 |
| Jadwal: ubah | PUT /api/admin/schedules/2 | 200 |
| Jadwal: daftar | GET /api/admin/schedules | 200 |
| Produk: hapus | DELETE /api/admin/products/13 | 204 |
| Kategori: hapus | DELETE /api/admin/categories/6 | 204 |
| Jadwal: hapus | DELETE /api/admin/schedules/2 | 204 |
| Produk: ubah setelah dihapus | PUT /api/admin/products/13 | 404 |

### 5. Admin - pesanan dan laporan

| Skenario | Endpoint | Status |
|---|---|---|
| Daftar pesanan | GET /api/admin/orders | 200 |
| Status pending ke confirmed | PATCH /api/admin/orders/1/status | 200 |
| Status melompat ke completed | PATCH /api/admin/orders/1/status | 422 |
| Batal tanpa alasan | PATCH /api/admin/orders/1/status | 422 |
| Nilai status tidak dikenal | PATCH /api/admin/orders/1/status | 422 |
| Pembayaran paid | PATCH /api/admin/orders/1/payment | 200 |
| Daftar customer (tanpa password/token) | GET /api/admin/customers | 200 |
| Laporan | GET /api/admin/report | 200 |
| Laporan, tanggal salah | GET /api/admin/report?from=bukan-tanggal | 422 |
| Ekspor CSV | GET /api/admin/report/export | 200 |

### 6. RBAC dan akses ditolak

| Skenario | Endpoint | Status |
|---|---|---|
| /me tanpa token | GET /api/me | 401 |
| /orders tanpa token | GET /api/orders | 401 |
| /admin/orders tanpa token | GET /api/admin/orders | 401 |
| Token palsu | GET /api/me | 401 |
| Customer akses /admin/orders | GET /api/admin/orders | 403 |
| Customer buat kategori | POST /api/admin/categories | 403 |
| Customer ubah status pesanan | PATCH /api/admin/orders/1/status | 403 |
| Customer hapus produk | DELETE /api/admin/products/1 | 403 |
| Admin akses /orders milik customer | GET /api/orders | 403 |
| Admin buat pesanan | POST /api/orders | 403 |
| Customer lain membaca pesanan orang lain | GET /api/orders/1 | 403 |
| Tipe CRUD tidak dikenal | GET /api/admin/pengguna | 404 |
| ID non-numerik | PUT /api/admin/products/abc | 404 |

### 7. Logout

| Skenario | Endpoint | Status |
|---|---|---|
| Cabut token customer | POST /api/logout | 200 |
| /me setelah logout | GET /api/me | 401 |

## Cakupan

- Autentikasi token: register, login, logout, token palsu, dan pencegahan penyisipan role.
- RBAC: pemisahan peran admin dan customer, termasuk kepemilikan pesanan.
- CRUD: kategori, produk, dan jadwal (create, read, update, delete).
- Validasi: status 422 untuk input tidak valid, 409 untuk konflik relasi, 404 dan 405 untuk rute atau method yang salah.

## Catatan

- Skenario galat server (5xx) belum tercakup dalam koleksi ini.
- Pengujian dijalankan pada database SQLite lokal, bukan MySQL.

## Cara mengulang

```bash
php artisan migrate:fresh --seed
php artisan serve        # terminal terpisah
newman run "postman/MealOrder API - Milestone 2.postman_collection.json" \
  -e "postman/MealOrder.postman_environment.json" \
  -r cli,json --reporter-json-export "pengujian_postman/hasil.json"
```

## Tangkapan layar

Letakkan screenshot ringkasan Newman di folder ini (`bukti/`), misalnya `newman-ringkasan.png`.

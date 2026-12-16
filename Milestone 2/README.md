# MealOrder - Milestone 2: Backend API

Backend API MealOrder (Laravel, autentikasi bearer token Laravel Sanctum) beserta
dokumentasi dan bukti pengujian.

## Isi folder

| Folder / berkas | Isi |
|---|---|
| `backend/` | Kode Laravel (tanpa `vendor`, `node_modules`, dan `.env`) |
| `docs/` | Dokumentasi: `API.md`, `ERD.md`, `DEPLOY.md`, `TESTING.md`, `TESTING-REPORT.md`, `INSTALLATION.md`, `DATABASE.md` |
| `postman/` | Collection dan environment Postman |
| `pengujian_postman/` | Hasil run Newman (`hasil.json`) |
| `bukti/` | `BUKTI-PENGUJIAN.md` dan screenshot hasil uji |
| `BACA_DULU.txt` | Langkah singkat menjalankan proyek |

## Hasil pengujian

Newman: **68 request, 88 assertion, 0 gagal**. Rincian per skenario ada di
[`bukti/BUKTI-PENGUJIAN.md`](bukti/BUKTI-PENGUJIAN.md).

## Endpoint utama

**Autentikasi**

- `POST /api/register`, `POST /api/login`, `POST /api/logout`, `GET /api/me`

**Publik**

- `GET /api/ping`, `/api/settings`, `/api/categories`, `/api/catalog`, `/api/schedules`
- `POST /api/quote`

**Customer**

- `GET|POST /api/orders`, `GET /api/orders/{id}`

**Admin**

- CRUD `/api/admin/categories`, `/api/admin/products`, `/api/admin/schedules`
- `GET /api/admin/orders`, `PATCH /api/admin/orders/{id}/status`, `PATCH /api/admin/orders/{id}/payment`
- `GET /api/admin/customers`, `GET /api/admin/report`, `GET /api/admin/report/export`

Spesifikasi lengkap ada di [`docs/API.md`](docs/API.md).

## Autentikasi

Setelah login, kirim header berikut pada request yang dilindungi:

```
Authorization: Bearer <token>
Accept: application/json
```

Peran akun baru selalu `customer`. Peran `admin` hanya dari seeder.

## Menjalankan

Lihat [`BACA_DULU.txt`](BACA_DULU.txt) untuk langkah singkat, dan `docs/INSTALLATION.md`
untuk panduan lengkap.

## Penanda versi

Tag git `m02` menandai versi milestone ini.

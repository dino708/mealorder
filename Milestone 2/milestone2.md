MEALORDER - MILESTONE 2: LANGKAH SINGKAT MENJALANKAN
====================================================

Kebutuhan: PHP 8.2+, Composer 2, Node.js, Newman (npm install -g newman).
Ekstensi PHP: pdo_sqlite, mbstring, xml, curl, zip, gd, fileinfo.

1. Masuk ke folder backend
   cd backend

2. Pasang dependensi
   composer install

3. Siapkan .env
   cp .env.example .env
   php artisan key:generate

4. Pakai SQLite
   Di .env ubah:
     DB_CONNECTION=sqlite
   (beri tanda # pada DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
   Lalu buat berkasnya:
     touch database/database.sqlite

5. Aktifkan data contoh (seeder)
   Di .env pastikan:
     APP_ENV=local
     MEAL_SEED_CATALOG=true
     MEAL_SEED_DEV_ACCOUNTS=true

6. Migrasi dan isi data
   php artisan config:clear
   php artisan migrate:fresh --seed

   Hasilnya: 2 akun, 12 produk, 1 jadwal pre-order.

7. Jalankan server (biarkan terbuka)
   php artisan serve
   -> http://127.0.0.1:8000

8. Jalankan pengujian (terminal lain, dari folder Milestone 2)
   newman run "postman/MealOrder API - Milestone 2.postman_collection.json" \
     -e "postman/MealOrder.postman_environment.json" \
     -r cli,json --reporter-json-export "pengujian_postman/hasil.json"

   Hasil yang diharapkan: 68 request, 88 assertion, 0 gagal.

AKUN UJI (hanya untuk lokal)
----------------------------
  admin@example.test      / DemoOnly123!
  customer@example.test   / DemoOnly123!

CATATAN
-------
- Jika Newman gagal 401 atau katalog kosong, ulangi langkah 5 dan 6, lalu
  restart php artisan serve.
- Jalankan "php artisan migrate:fresh --seed" sebelum mengulang pengujian,
  karena setiap run mengubah isi database.
- Rincian hasil: bukti/BUKTI-PENGUJIAN.md

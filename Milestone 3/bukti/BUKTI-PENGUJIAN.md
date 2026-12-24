# Bukti pengujian frontend (commit 936a2c2)

Dijalankan dengan tools/ui_mock_test.py di Chromium. API dan data DITIRU (mock), bukan server Laravel asli.
Screenshot diambil oleh Claude; font disisipkan lokal untuk pengambilan gambar.

Lulus:

- Customer: katalog 12 menu, pencarian, tambah keranjang, estimasi, checkout
- Lebar 390px dan 768px tanpa geser horizontal
- Admin: preview foto, file tidak valid ditolak, navigasi, status pesanan, pembayaran

## Customer desktop

![Customer desktop](bukti/customer-desktop.png)

## Customer HP

![Customer HP](bukti/customer-mobile.png)

## Admin

![Admin](bukti/admin-desktop.png)

## Form upload

![Form upload](bukti/admin-form.png)

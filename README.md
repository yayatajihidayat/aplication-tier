# Application Tier - Toko Delltha Tani (PHP REST API)

Backend REST API berbasis PHP native (PDO MySQL) untuk `client-tier-delltha-tani`.

## Cara Memindahkan & Menjalankan di Laragon

1. Pindahkan/salin folder `application-tier-delltha-tani` ke direktori web Laragon, misalnya:
   ```
   C:\laragon\www\application-tier-delltha-tani
   ```
2. Jalankan **Apache** dan **MySQL** di Laragon.
3. Import database dari file:
   ```
   database/delltha_tani.sql
   ```
   Bisa lewat HeidiSQL / phpMyAdmin (otomatis membuat database `delltha_tani`, 11 tabel, dan data awal Toko Delltha Tani).
4. Sesuaikan kredensial database di `config/database.php` jika berbeda dari default Laragon (`root` / password kosong).
5. Uji di browser:
   - `http://localhost/application-tier-delltha-tani/public/`
   - `http://localhost/application-tier-delltha-tani/public/dashboard`
   - `http://localhost/application-tier-delltha-tani/public/kategori-produk`
   - `http://localhost/application-tier-delltha-tani/public/stok-menipis`
   - `http://localhost/application-tier-delltha-tani/public/laporan-stok?dari=2026-12-01&sampai=2026-12-31`

## Daftar Endpoint

| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/public/dashboard` | Ringkasan KPI (Total Produk, Total Pemasok, Stok Menipis, Stok Habis) & daftar transaksi terbaru |
| `GET` | `/public/kategori-produk` | Daftar kategori produk untuk dropdown filter |
| `GET` | `/public/stok-menipis` | Daftar produk dengan status `STOK MENIPIS` dan `HABIS` (mendukung query `?kategori=...&status=...`) |
| `GET` | `/public/laporan-stok` | Rekap stok masuk, keluar, dan sisa (mendukung query `?dari=YYYY-MM-DD&sampai=YYYY-MM-DD`) |

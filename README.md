# Application-Tier (PHP Native REST API) - MyGudang

Layer **Application-Tier (Business Logic Layer / Service + Data Access Layer / DAO)** untuk aplikasi **MyGudang - Toko Delltha Tani**.

## Endpoint REST API (`http://localhost/aplication-tier/public`)
- `GET /dashboard` — Ringkasan kartu Dashboard & 15 transaksi terbaru.
- `GET|POST /produk`, `GET|PUT|DELETE /produk/{id}` — CRUD Data Produk Pertanian (mendukung `?search=&limit=&offset=`).
- `GET|POST /kategori`, `GET|PUT|DELETE /kategori/{id}` — CRUD Kategori Produk.
- `GET|POST /satuan`, `GET|PUT|DELETE /satuan/{id}` — CRUD Satuan Produk.
- `GET|POST /pemasok`, `GET|PUT|DELETE /pemasok/{id}` — CRUD Data Pemasok.
- `GET /jenis-keluar`, `GET /jenis-keluar/{id}` — Master Jenis Barang Keluar.
- `GET|POST /barang-keluar`, `GET|PUT|DELETE /barang-keluar/{id}` — CRUD Transaksi Barang Keluar (transaksional PDO + pemotongan/pengembalian stok produk otomatis).

Setiap aksi Create, Update, dan Delete secara otomatis mengirim notifikasi realtime ke `POST http://localhost:3000/notify` pada `web-socket-kelompok1`.

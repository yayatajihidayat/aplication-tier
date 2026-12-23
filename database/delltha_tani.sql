CREATE DATABASE IF NOT EXISTS db_delltha_tani;
USE db_delltha_tani;

CREATE TABLE IF NOT EXISTS kategori_produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(60) NOT NULL,
  is_produk_tani BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE IF NOT EXISTS satuan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_satuan VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS pemasok (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_pemasok VARCHAR(20) NOT NULL UNIQUE,
  nama_pemasok VARCHAR(100) NOT NULL,
  kontak_person VARCHAR(100),
  no_telepon VARCHAR(20),
  email VARCHAR(100),
  alamat VARCHAR(255),
  active BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE IF NOT EXISTS produk_tani (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_barang VARCHAR(20) NOT NULL UNIQUE,
  nama_barang VARCHAR(100) NOT NULL,
  id_kategori_produk INT NOT NULL,
  id_satuan INT NOT NULL,
  id_pemasok INT NOT NULL,
  stok INT NOT NULL DEFAULT 0 CHECK (stok >= 0),
  stok_minimum INT NOT NULL DEFAULT 0,
  status_stok VARCHAR(15) AS (CASE
    WHEN stok = 0 THEN 'HABIS'
    WHEN stok <= stok_minimum THEN 'STOK MENIPIS'
    ELSE 'AMAN' END),
  FOREIGN KEY (id_kategori_produk) REFERENCES kategori_produk(id),
  FOREIGN KEY (id_satuan) REFERENCES satuan(id),
  FOREIGN KEY (id_pemasok) REFERENCES pemasok(id)
);

CREATE TABLE IF NOT EXISTS barang_masuk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tanggal DATE NOT NULL,
  id_pemasok INT NOT NULL,
  total_item INT NOT NULL DEFAULT 0,
  catatan VARCHAR(255),
  FOREIGN KEY (id_pemasok) REFERENCES pemasok(id)
);

CREATE TABLE IF NOT EXISTS barang_masuk_detail (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_barang_masuk INT NOT NULL,
  id_produk_tani INT NOT NULL,
  jumlah_barang_masuk INT NOT NULL CHECK (jumlah_barang_masuk > 0),
  tgl_kadaluarsa DATE,
  FOREIGN KEY (id_barang_masuk) REFERENCES barang_masuk(id),
  FOREIGN KEY (id_produk_tani) REFERENCES produk_tani(id)
);

CREATE TABLE IF NOT EXISTS jenis_barang_keluar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  keterangan VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS barang_keluar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tanggal DATE NOT NULL,
  id_jenis_barang_keluar INT NOT NULL,
  keterangan VARCHAR(255),
  FOREIGN KEY (id_jenis_barang_keluar)
    REFERENCES jenis_barang_keluar(id)
);

CREATE TABLE IF NOT EXISTS barang_keluar_detail (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_barang_keluar INT NOT NULL,
  id_produk_tani INT NOT NULL,
  jumlah_barang_keluar INT NOT NULL CHECK (jumlah_barang_keluar > 0),
  FOREIGN KEY (id_barang_keluar) REFERENCES barang_keluar(id),
  FOREIGN KEY (id_produk_tani) REFERENCES produk_tani(id)
);

-- =========================================================
-- SEED DATA (Opsional: jalankan jika tabel masih kosong)
-- =========================================================

INSERT INTO kategori_produk (id, nama_kategori, is_produk_tani) VALUES
(1, 'Pupuk', TRUE),
(2, 'Insektisida', TRUE),
(3, 'Herbisida', TRUE),
(4, 'Fungisida', TRUE),
(5, 'Benih Tanaman', TRUE),
(6, 'Alat & Perlengkapan Tani', TRUE),
(7, 'ZPT & Nutrisi Tanaman', TRUE);

INSERT INTO satuan (id, nama_satuan) VALUES
(1, 'sak'),
(2, 'pack'),
(3, 'botol'),
(4, 'sachet'),
(5, 'unit'),
(6, 'roll'),
(7, 'Jeriken'),
(8, 'pcs'),
(9, 'Bal'),
(10, 'Dus');

INSERT INTO pemasok (id, kode_pemasok, nama_pemasok, kontak_person, no_telepon, email, alamat, active) VALUES
(1, 'SUP-001', 'PT Pupuk Kujang Cikampek', 'H. Ahmad Fauzi', '081221457780', 'ptpupukkujangcikampek@gmail.com', 'Jl. Jend. A. Yani No. 39, Cikampek, Kab. Karawang, Jawa Barat', TRUE),
(2, 'SUP-002', 'PT Dharma Ayu Tani', 'Dedi Kurniawan', '085294113022', 'ptdharmaayutani@gmail.com', 'Jl. Samsu No. 25, Margadadi, Kec. Indramayu, Kab. Indramayu', TRUE),
(3, 'SUP-003', 'PT Bayer Indonesia', 'Rina Marlina', '082150882190', 'ptbayerindonesia@gmail.com', 'Menara Astra Lt. 33, Jl. Jend. Sudirman Kav. 5-6, Jakarta Pusat', TRUE),
(4, 'SUP-004', 'PT Syngenta Indonesia', 'Dariyat', '081375874736', 'ptsyngentaindonesia@gmail.com', 'Gedung CIBIS Nine Lt. 6, Jl. TB Simatupang No. 2, Jakarta Selatan', TRUE),
(5, 'SUP-005', 'Toko Dewa Tani', 'Slamet Riyadi', '081324096615', 'tokodewatani@gmail.com', 'Jl. Raya Rancajawat, Kec. Tukdana, Kab. Indramayu', TRUE),
(6, 'SUP-006', 'Toko Widargo Cirebon', 'Taufik Hidayat', '087833108841', 'tokowidargocirebon@gmail.com', 'Jl. Kebon Balok No. 2, Pekalangan, Kec. Pekalipan, Kota Cirebon', TRUE);

INSERT INTO produk_tani (id, kode_barang, nama_barang, id_kategori_produk, id_satuan, id_pemasok, stok, stok_minimum) VALUES
(1, 'PRDK-PPK-001', 'Pupuk Urea 50kg', 1, 1, 1, 108, 30),
(2, 'PRDK-PPK-002', 'Pupuk NPK (Phonska) 50kg', 1, 1, 1, 122, 30),
(3, 'PRDK-PPK-003', 'Pupuk NPK Mutiara 16-16-16 50kg', 1, 1, 2, 34, 20),
(4, 'PRDK-INS-001', 'Insektisida Virtako 300SC 100ml', 2, 3, 4, 30, 15),
(5, 'PRDK-INS-002', 'Insektisida Plenum 50WG 100gr', 2, 4, 4, 25, 15),
(6, 'PRDK-HRB-001', 'Herbisida Roundup 486SL 1 Liter', 3, 3, 2, 27, 20),
(7, 'PRDK-FNG-001', 'Fungisida Antracol 70WP 1kg', 4, 2, 3, 42, 15),
(8, 'PRDK-BNH-001', 'Benih Padi Inpari 32 HDB (5kg)', 5, 2, 5, 5, 5),
(9, 'PRDK-BNH-002', 'Benih Padi Ciherang (5kg)', 5, 2, 5, 25, 5),
(10, 'PRDK-BNH-003', 'Benih Padi Ketan (5kg)', 5, 2, 5, 15, 5),
(11, 'PRDK-ALT-001', 'Tangki Sprayer Elektrik Swan 16L', 6, 5, 6, 7, 3),
(12, 'PRDK-ALT-002', 'Plastik Mulsa Hitam Perak', 6, 6, 6, 0, 5),
(13, 'PRDK-ZPT-001', 'ZPT Atonik 6.5L 500ml', 7, 3, 2, 30, 15);

INSERT INTO barang_masuk (id, tanggal, id_pemasok, total_item, catatan) VALUES
(1, '2026-12-01', 1, 2, 'Restock pupuk Urea dan NPK (Phonska) menjelang musim tanam'),
(2, '2026-12-02', 2, 1, 'Restock pupuk NPK Mutiara 16-16-16'),
(3, '2026-12-03', 3, 1, 'Restock fungisida Antracol'),
(4, '2026-12-04', 5, 2, 'Restock benih padi Inpari 32 dan Ciherang');

INSERT INTO barang_masuk_detail (id, id_barang_masuk, id_produk_tani, jumlah_barang_masuk, tgl_kadaluarsa) VALUES
(1, 1, 1, 50, '2028-12-01'),
(2, 1, 2, 50, '2028-12-01'),
(3, 2, 3, 10, '2028-10-15'),
(4, 3, 7, 12, '2028-08-20'),
(5, 4, 8, 5, '2027-06-01'),
(6, 4, 9, 10, '2027-06-01');

INSERT INTO jenis_barang_keluar (id, keterangan) VALUES
(1, 'Penjualan'),
(2, 'Distribusi'),
(3, 'Retur'),
(4, 'Rusak'),
(5, 'Kedaluwarsa');

INSERT INTO barang_keluar (id, tanggal, id_jenis_barang_keluar, keterangan) VALUES
(1, '2026-12-03', 1, 'Penjualan pupuk Urea & herbisida'),
(2, '2026-12-05', 1, 'Order kelompok tani pupuk Urea, Phonska, Mutiara & benih'),
(3, '2026-12-06', 1, 'Penjualan insektisida, sprayer, dan mulsa'),
(4, '2026-12-07', 3, '1 zak pupuk NPK Mutiara sobek saat bongkar muat');

INSERT INTO barang_keluar_detail (id, id_barang_keluar, id_produk_tani, jumlah_barang_keluar) VALUES
(1, 1, 1, 12),
(2, 1, 6, 8),
(3, 2, 1, 30),
(4, 2, 2, 28),
(5, 2, 3, 10),
(6, 2, 8, 15),
(7, 3, 5, 5),
(8, 3, 11, 1),
(9, 3, 12, 4),
(10, 4, 3, 1);

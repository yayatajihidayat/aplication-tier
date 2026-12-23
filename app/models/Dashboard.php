<?php
class Dashboard extends Model {
    public function __construct($db) {
        parent::__construct($db);
    }

    public function getSummary(): array {
        $produkStats = $this->executeQuery(
            "SELECT COUNT(*) AS total_produk,
                    SUM(CASE WHEN status_stok = 'STOK MENIPIS' THEN 1 ELSE 0 END) AS stok_menipis,
                    SUM(CASE WHEN status_stok = 'HABIS' THEN 1 ELSE 0 END) AS stok_habis
             FROM produk_tani"
        )->fetch(PDO::FETCH_ASSOC);

        $pemasokStats = $this->executeQuery(
            "SELECT COUNT(*) AS total_pemasok FROM pemasok WHERE active = TRUE"
        )->fetch(PDO::FETCH_ASSOC);

        $recentSql = "SELECT * FROM (
                          SELECT bm.tanggal AS tanggal,
                                 CONCAT('BM-', LPAD(bm.id, 3, '0')) AS no_transaksi,
                                 'Barang Masuk' AS jenis,
                                 p.nama_barang AS produk,
                                 CONCAT(bmd.jumlah_barang_masuk, ' ', s.nama_satuan) AS jumlah,
                                 bm.id AS sort_id
                          FROM barang_masuk_detail bmd
                          INNER JOIN barang_masuk bm ON bm.id = bmd.id_barang_masuk
                          INNER JOIN produk_tani p ON p.id = bmd.id_produk_tani
                          INNER JOIN satuan s ON s.id = p.id_satuan
                          UNION ALL
                          SELECT bk.tanggal AS tanggal,
                                 CONCAT('BK-', LPAD(bk.id, 3, '0')) AS no_transaksi,
                                 'Barang Keluar' AS jenis,
                                 p.nama_barang AS produk,
                                 CONCAT(bkd.jumlah_barang_keluar, ' ', s.nama_satuan) AS jumlah,
                                 bk.id AS sort_id
                          FROM barang_keluar_detail bkd
                          INNER JOIN barang_keluar bk ON bk.id = bkd.id_barang_keluar
                          INNER JOIN produk_tani p ON p.id = bkd.id_produk_tani
                          INNER JOIN satuan s ON s.id = p.id_satuan
                      ) t
                      ORDER BY t.tanggal DESC, t.sort_id DESC
                      LIMIT 15";
        $transaksiTerbaru = $this->executeQuery($recentSql)->fetchAll(PDO::FETCH_ASSOC);

        return [
            'total_produk'      => (int)($produkStats['total_produk'] ?? 0),
            'total_pemasok'     => (int)($pemasokStats['total_pemasok'] ?? 0),
            'stok_menipis'      => (int)($produkStats['stok_menipis'] ?? 0),
            'stok_habis'        => (int)($produkStats['stok_habis'] ?? 0),
            'transaksi_terbaru' => $transaksiTerbaru
        ];
    }
}

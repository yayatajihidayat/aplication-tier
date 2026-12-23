<?php
class GudangModel extends Model {

    public function getDashboardSummary(int $limitTransaksi = 10): array {
        $totalProduk = (int) $this->executeQuery('SELECT COUNT(*) FROM produk_tani')->fetchColumn();
        $totalPemasok = (int) $this->executeQuery('SELECT COUNT(*) FROM pemasok WHERE active = 1')->fetchColumn();
        $stokMenipis = (int) $this->executeQuery(
            "SELECT COUNT(*) FROM produk_tani WHERE status_stok = 'STOK MENIPIS'"
        )->fetchColumn();
        $stokHabis = (int) $this->executeQuery(
            "SELECT COUNT(*) FROM produk_tani WHERE status_stok = 'HABIS'"
        )->fetchColumn();

        $sqlTransaksi = "
            SELECT
                DATE_FORMAT(t.tanggal, '%d/%m/%Y') AS tanggal,
                t.no_transaksi,
                t.jenis,
                t.nama_barang,
                t.jumlah,
                t.nama_satuan
            FROM (
                SELECT
                    bm.tanggal,
                    CONCAT('BM-', LPAD(bm.id, 3, '0')) AS no_transaksi,
                    'Barang Masuk' AS jenis,
                    p.nama_barang,
                    bmd.jumlah_barang_masuk AS jumlah,
                    s.nama_satuan
                FROM barang_masuk bm
                INNER JOIN barang_masuk_detail bmd ON bmd.id_barang_masuk = bm.id
                INNER JOIN produk_tani p ON p.id = bmd.id_produk_tani
                INNER JOIN satuan s ON s.id = p.id_satuan

                UNION ALL

                SELECT
                    bk.tanggal,
                    CONCAT('BK-', LPAD(bk.id, 3, '0')) AS no_transaksi,
                    'Barang Keluar' AS jenis,
                    p.nama_barang,
                    bkd.jumlah_barang_keluar AS jumlah,
                    s.nama_satuan
                FROM barang_keluar bk
                INNER JOIN barang_keluar_detail bkd ON bkd.id_barang_keluar = bk.id
                INNER JOIN produk_tani p ON p.id = bkd.id_produk_tani
                INNER JOIN satuan s ON s.id = p.id_satuan
            ) t
            ORDER BY t.tanggal DESC, t.no_transaksi DESC
            LIMIT :limit
        ";

        $stmt = $this->conn->prepare($sqlTransaksi);
        $stmt->bindValue(':limit', $limitTransaksi, PDO::PARAM_INT);
        $stmt->execute();

        $transaksi = array_map(static function (array $row): array {
            return [
                'tanggal' => $row['tanggal'],
                'no_transaksi' => $row['no_transaksi'],
                'jenis' => $row['jenis'],
                'nama_barang' => $row['nama_barang'],
                'jumlah' => (int) $row['jumlah'],
                'nama_satuan' => $row['nama_satuan'],
            ];
        }, $stmt->fetchAll());

        return [
            'total_produk' => $totalProduk,
            'total_pemasok' => $totalPemasok,
            'stok_menipis' => $stokMenipis,
            'stok_habis' => $stokHabis,
            'transaksi_terbaru' => $transaksi,
        ];
    }

    public function getKategoriProduk(): array {
        $stmt = $this->executeQuery('SELECT id, nama_kategori, is_produk_tani FROM kategori_produk ORDER BY id ASC');
        return array_map(static function (array $row): array {
            return [
                'id' => (int) $row['id'],
                'nama_kategori' => $row['nama_kategori'],
                'is_produk_tani' => (bool) $row['is_produk_tani'],
            ];
        }, $stmt->fetchAll());
    }

    public function getSatuanList(): array {
        $stmt = $this->executeQuery('SELECT id, nama_satuan FROM satuan ORDER BY id ASC');
        return array_map(static function (array $row): array {
            return [
                'id' => (int) $row['id'],
                'nama_satuan' => $row['nama_satuan'],
            ];
        }, $stmt->fetchAll());
    }

    public function getPemasokList(): array {
        $stmt = $this->executeQuery(
            'SELECT id, kode_pemasok, nama_pemasok, kontak_person, no_telepon, email, alamat, active FROM pemasok WHERE active = 1 ORDER BY id ASC'
        );
        return array_map(static function (array $row): array {
            return [
                'id' => (int) $row['id'],
                'kode_pemasok' => $row['kode_pemasok'],
                'nama_pemasok' => $row['nama_pemasok'],
                'kontak_person' => $row['kontak_person'],
                'no_telepon' => $row['no_telepon'],
                'email' => $row['email'],
                'alamat' => $row['alamat'],
                'active' => (bool) $row['active'],
            ];
        }, $stmt->fetchAll());
    }

    public function getStokSaatIni(?string $kategori = null, ?string $status = null): array {
        $sql = "
            SELECT
                p.id,
                p.kode_barang,
                p.nama_barang,
                p.id_kategori_produk,
                k.nama_kategori,
                p.id_satuan,
                s.nama_satuan,
                p.id_pemasok,
                pm.nama_pemasok,
                p.stok,
                p.stok_minimum,
                p.status_stok
            FROM produk_tani p
            INNER JOIN kategori_produk k ON k.id = p.id_kategori_produk
            INNER JOIN satuan s ON s.id = p.id_satuan
            INNER JOIN pemasok pm ON pm.id = p.id_pemasok
            WHERE p.status_stok IN ('STOK MENIPIS', 'HABIS')
        ";

        $params = [];
        if ($kategori !== null && $kategori !== '' && strcasecmp($kategori, 'Semua kategori') !== 0) {
            $sql .= ' AND k.nama_kategori = :kategori';
            $params[':kategori'] = $kategori;
        }
        if ($status !== null && $status !== '' && strcasecmp($status, 'Semua status') !== 0) {
            $upper = strtoupper($status);
            if ($upper === 'MENIPIS' || $upper === 'STOK MENIPIS') {
                $sql .= " AND p.status_stok = 'STOK MENIPIS'";
            } elseif ($upper === 'HABIS') {
                $sql .= " AND p.status_stok = 'HABIS'";
            }
        }
        $sql .= ' ORDER BY p.stok ASC, p.kode_barang ASC';

        $stmt = $this->executeQuery($sql, $params);
        return array_map(static function (array $row): array {
            return [
                'id' => (int) $row['id'],
                'kode_barang' => $row['kode_barang'],
                'nama_barang' => $row['nama_barang'],
                'id_kategori_produk' => (int) $row['id_kategori_produk'],
                'nama_kategori' => $row['nama_kategori'],
                'id_satuan' => (int) $row['id_satuan'],
                'nama_satuan' => $row['nama_satuan'],
                'id_pemasok' => (int) $row['id_pemasok'],
                'nama_pemasok' => $row['nama_pemasok'],
                'stok' => (int) $row['stok'],
                'stok_minimum' => (int) $row['stok_minimum'],
                'status_stok' => $row['status_stok'],
            ];
        }, $stmt->fetchAll());
    }

    public function createProduk(array $data): int {
        $sql = "INSERT INTO produk_tani
                (kode_barang, nama_barang, id_kategori_produk, id_satuan, id_pemasok, stok, stok_minimum)
                VALUES (:kode_barang, :nama_barang, :id_kategori_produk, :id_satuan, :id_pemasok, :stok, :stok_minimum)";
        $this->executeQuery($sql, [
            ':kode_barang' => $data['kode_barang'],
            ':nama_barang' => $data['nama_barang'],
            ':id_kategori_produk' => (int) $data['id_kategori_produk'],
            ':id_satuan' => (int) $data['id_satuan'],
            ':id_pemasok' => (int) $data['id_pemasok'],
            ':stok' => (int) $data['stok'],
            ':stok_minimum' => (int) $data['stok_minimum'],
        ]);
        return (int) $this->conn->lastInsertId();
    }

    public function updateProduk(int $id, array $data): bool {
        $sql = "UPDATE produk_tani
                SET kode_barang = :kode_barang,
                    nama_barang = :nama_barang,
                    id_kategori_produk = :id_kategori_produk,
                    id_satuan = :id_satuan,
                    id_pemasok = :id_pemasok,
                    stok = :stok,
                    stok_minimum = :stok_minimum
                WHERE id = :id";
        $stmt = $this->executeQuery($sql, [
            ':kode_barang' => $data['kode_barang'],
            ':nama_barang' => $data['nama_barang'],
            ':id_kategori_produk' => (int) $data['id_kategori_produk'],
            ':id_satuan' => (int) $data['id_satuan'],
            ':id_pemasok' => (int) $data['id_pemasok'],
            ':stok' => (int) $data['stok'],
            ':stok_minimum' => (int) $data['stok_minimum'],
            ':id' => $id,
        ]);
        return $stmt->rowCount() >= 0;
    }

    public function deleteProduk(int $id): bool {
        $stmt = $this->executeQuery('DELETE FROM produk_tani WHERE id = :id', [':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function getLaporanStok(?string $dari, ?string $sampai): array {
        $masukCond = [];
        $keluarCond = [];
        $params = [];

        if ($dari !== null && $dari !== '') {
            $masukCond[] = 'bm.tanggal >= :dari_masuk';
            $keluarCond[] = 'bk.tanggal >= :dari_keluar';
            $params[':dari_masuk'] = $dari;
            $params[':dari_keluar'] = $dari;
        }
        if ($sampai !== null && $sampai !== '') {
            $masukCond[] = 'bm.tanggal <= :sampai_masuk';
            $keluarCond[] = 'bk.tanggal <= :sampai_keluar';
            $params[':sampai_masuk'] = $sampai;
            $params[':sampai_keluar'] = $sampai;
        }

        $masukWhere = $masukCond ? 'WHERE ' . implode(' AND ', $masukCond) : '';
        $keluarWhere = $keluarCond ? 'WHERE ' . implode(' AND ', $keluarCond) : '';

        $sql = "
            SELECT
                p.id AS id_produk_tani,
                p.kode_barang,
                p.nama_barang,
                s.nama_satuan,
                COALESCE(m.total_masuk, 0) AS masuk,
                COALESCE(k.total_keluar, 0) AS keluar,
                p.stok AS sisa
            FROM produk_tani p
            INNER JOIN satuan s ON s.id = p.id_satuan
            LEFT JOIN (
                SELECT bmd.id_produk_tani, SUM(bmd.jumlah_barang_masuk) AS total_masuk
                FROM barang_masuk_detail bmd
                INNER JOIN barang_masuk bm ON bm.id = bmd.id_barang_masuk
                {$masukWhere}
                GROUP BY bmd.id_produk_tani
            ) m ON m.id_produk_tani = p.id
            LEFT JOIN (
                SELECT bkd.id_produk_tani, SUM(bkd.jumlah_barang_keluar) AS total_keluar
                FROM barang_keluar_detail bkd
                INNER JOIN barang_keluar bk ON bk.id = bkd.id_barang_keluar
                {$keluarWhere}
                GROUP BY bkd.id_produk_tani
            ) k ON k.id_produk_tani = p.id
            ORDER BY p.id ASC
        ";

        $stmt = $this->executeQuery($sql, $params);
        return array_map(static function (array $row): array {
            return [
                'id_produk_tani' => (int) $row['id_produk_tani'],
                'kode_barang' => $row['kode_barang'],
                'nama_barang' => $row['nama_barang'],
                'nama_satuan' => $row['nama_satuan'],
                'masuk' => (int) $row['masuk'],
                'keluar' => (int) $row['keluar'],
                'sisa' => (int) $row['sisa'],
            ];
        }, $stmt->fetchAll());
    }
}

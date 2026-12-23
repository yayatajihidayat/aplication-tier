<?php
class BarangKeluar extends Model {
    public function __construct($db) {
        parent::__construct($db);
        $this->table = "barang_keluar";
    }

    public function getAll(): array {
        $headerSql = "SELECT bk.id,
                             bk.tanggal,
                             bk.id_jenis_barang_keluar,
                             jbk.keterangan AS jenis_keluar,
                             bk.keterangan
                      FROM barang_keluar bk
                      INNER JOIN jenis_barang_keluar jbk ON jbk.id = bk.id_jenis_barang_keluar
                      ORDER BY bk.tanggal DESC, bk.id DESC";
        $headers = $this->executeQuery($headerSql)->fetchAll(PDO::FETCH_ASSOC);
        if (empty($headers)) {
            return [];
        }

        $detailSql = "SELECT d.id,
                             d.id_barang_keluar,
                             d.id_produk_tani,
                             p.kode_barang,
                             p.nama_barang,
                             s.nama_satuan,
                             d.jumlah_barang_keluar
                      FROM barang_keluar_detail d
                      INNER JOIN produk_tani p ON p.id = d.id_produk_tani
                      INNER JOIN satuan s ON s.id = p.id_satuan
                      ORDER BY d.id ASC";
        $details = $this->executeQuery($detailSql)->fetchAll(PDO::FETCH_ASSOC);

        $detailsByHeader = [];
        foreach ($details as $d) {
            $hid = (int)$d['id_barang_keluar'];
            $detailsByHeader[$hid][] = [
                'id'                   => (int)$d['id'],
                'id_barang_keluar'     => $hid,
                'id_produk_tani'       => (int)$d['id_produk_tani'],
                'kode_barang'          => $d['kode_barang'],
                'nama_barang'          => $d['nama_barang'],
                'nama_satuan'          => $d['nama_satuan'],
                'jumlah_barang_keluar' => (int)$d['jumlah_barang_keluar']
            ];
        }

        $result = [];
        foreach ($headers as $h) {
            $id = (int)$h['id'];
            $items = $detailsByHeader[$id] ?? [];
            $result[] = $this->formatHeaderWithItems($h, $items);
        }
        return $result;
    }

    public function getById(int $id): ?array {
        $headerSql = "SELECT bk.id,
                             bk.tanggal,
                             bk.id_jenis_barang_keluar,
                             jbk.keterangan AS jenis_keluar,
                             bk.keterangan
                      FROM barang_keluar bk
                      INNER JOIN jenis_barang_keluar jbk ON jbk.id = bk.id_jenis_barang_keluar
                      WHERE bk.id = :id LIMIT 1";
        $header = $this->executeQuery($headerSql, [':id' => $id])->fetch(PDO::FETCH_ASSOC);
        if (!$header) {
            return null;
        }

        $detailSql = "SELECT d.id,
                             d.id_barang_keluar,
                             d.id_produk_tani,
                             p.kode_barang,
                             p.nama_barang,
                             s.nama_satuan,
                             d.jumlah_barang_keluar
                      FROM barang_keluar_detail d
                      INNER JOIN produk_tani p ON p.id = d.id_produk_tani
                      INNER JOIN satuan s ON s.id = p.id_satuan
                      WHERE d.id_barang_keluar = :id
                      ORDER BY d.id ASC";
        $rawDetails = $this->executeQuery($detailSql, [':id' => $id])->fetchAll(PDO::FETCH_ASSOC);
        $items = [];
        foreach ($rawDetails as $d) {
            $items[] = [
                'id'                   => (int)$d['id'],
                'id_barang_keluar'     => (int)$d['id_barang_keluar'],
                'id_produk_tani'       => (int)$d['id_produk_tani'],
                'kode_barang'          => $d['kode_barang'],
                'nama_barang'          => $d['nama_barang'],
                'nama_satuan'          => $d['nama_satuan'],
                'jumlah_barang_keluar' => (int)$d['jumlah_barang_keluar']
            ];
        }

        return $this->formatHeaderWithItems($header, $items);
    }

    public function createTransaction(string $tanggal, int $idJenis, ?string $keterangan, array $items): int {
        $this->conn->beginTransaction();
        try {
            // Validasi & kurangi stok setiap produk
            $aggregated = $this->aggregateItems($items);
            foreach ($aggregated as $idProduk => $totalQty) {
                $this->lockAndValidateStock($idProduk, $totalQty);
            }

            $stmtHeader = $this->conn->prepare(
                "INSERT INTO barang_keluar (tanggal, id_jenis_barang_keluar, keterangan)
                 VALUES (:tanggal, :id_jenis, :keterangan)"
            );
            $stmtHeader->execute([
                ':tanggal'    => $tanggal,
                ':id_jenis'   => $idJenis,
                ':keterangan' => $keterangan
            ]);
            $idBarangKeluar = (int)$this->conn->lastInsertId();

            $stmtDetail = $this->conn->prepare(
                "INSERT INTO barang_keluar_detail (id_barang_keluar, id_produk_tani, jumlah_barang_keluar)
                 VALUES (:id_bk, :id_produk, :jumlah)"
            );
            $stmtDeduct = $this->conn->prepare(
                "UPDATE produk_tani SET stok = stok - :jumlah WHERE id = :id_produk"
            );

            foreach ($items as $item) {
                $idProduk = (int)$item['id_produk_tani'];
                $qty = (int)$item['jumlah_barang_keluar'];
                $stmtDetail->execute([
                    ':id_bk'     => $idBarangKeluar,
                    ':id_produk' => $idProduk,
                    ':jumlah'    => $qty
                ]);
                $stmtDeduct->execute([
                    ':jumlah'    => $qty,
                    ':id_produk' => $idProduk
                ]);
            }

            $this->conn->commit();
            return $idBarangKeluar;
        } catch (Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    public function updateTransaction(int $id, string $tanggal, int $idJenis, ?string $keterangan, array $items): void {
        $this->conn->beginTransaction();
        try {
            $check = $this->conn->prepare("SELECT id FROM barang_keluar WHERE id = :id FOR UPDATE");
            $check->execute([':id' => $id]);
            if (!$check->fetch(PDO::FETCH_ASSOC)) {
                throw new Exception("Transaksi Barang Keluar tidak ditemukan");
            }

            // Kembalikan stok dari detail lama terlebih dahulu
            $oldDetailsStmt = $this->conn->prepare(
                "SELECT id_produk_tani, jumlah_barang_keluar
                 FROM barang_keluar_detail WHERE id_barang_keluar = :id"
            );
            $oldDetailsStmt->execute([':id' => $id]);
            $oldDetails = $oldDetailsStmt->fetchAll(PDO::FETCH_ASSOC);

            $restoreStmt = $this->conn->prepare(
                "UPDATE produk_tani SET stok = stok + :jumlah WHERE id = :id_produk"
            );
            foreach ($oldDetails as $od) {
                $restoreStmt->execute([
                    ':jumlah'    => (int)$od['jumlah_barang_keluar'],
                    ':id_produk' => (int)$od['id_produk_tani']
                ]);
            }

            // Validasi stok untuk detail baru
            $aggregated = $this->aggregateItems($items);
            foreach ($aggregated as $idProduk => $totalQty) {
                $this->lockAndValidateStock($idProduk, $totalQty);
            }

            // Update header
            $updHeader = $this->conn->prepare(
                "UPDATE barang_keluar
                 SET tanggal = :tanggal,
                     id_jenis_barang_keluar = :id_jenis,
                     keterangan = :keterangan
                 WHERE id = :id"
            );
            $updHeader->execute([
                ':id'         => $id,
                ':tanggal'    => $tanggal,
                ':id_jenis'   => $idJenis,
                ':keterangan' => $keterangan
            ]);

            // Ganti detail & kurangi stok baru
            $delDetails = $this->conn->prepare("DELETE FROM barang_keluar_detail WHERE id_barang_keluar = :id");
            $delDetails->execute([':id' => $id]);

            $stmtDetail = $this->conn->prepare(
                "INSERT INTO barang_keluar_detail (id_barang_keluar, id_produk_tani, jumlah_barang_keluar)
                 VALUES (:id_bk, :id_produk, :jumlah)"
            );
            $stmtDeduct = $this->conn->prepare(
                "UPDATE produk_tani SET stok = stok - :jumlah WHERE id = :id_produk"
            );

            foreach ($items as $item) {
                $idProduk = (int)$item['id_produk_tani'];
                $qty = (int)$item['jumlah_barang_keluar'];
                $stmtDetail->execute([
                    ':id_bk'     => $id,
                    ':id_produk' => $idProduk,
                    ':jumlah'    => $qty
                ]);
                $stmtDeduct->execute([
                    ':jumlah'    => $qty,
                    ':id_produk' => $idProduk
                ]);
            }

            $this->conn->commit();
        } catch (Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    public function deleteTransaction(int $id): void {
        $this->conn->beginTransaction();
        try {
            $check = $this->conn->prepare("SELECT id FROM barang_keluar WHERE id = :id FOR UPDATE");
            $check->execute([':id' => $id]);
            if (!$check->fetch(PDO::FETCH_ASSOC)) {
                throw new Exception("Transaksi Barang Keluar tidak ditemukan");
            }

            $detailsStmt = $this->conn->prepare(
                "SELECT id_produk_tani, jumlah_barang_keluar
                 FROM barang_keluar_detail WHERE id_barang_keluar = :id"
            );
            $detailsStmt->execute([':id' => $id]);
            $details = $detailsStmt->fetchAll(PDO::FETCH_ASSOC);

            $restoreStmt = $this->conn->prepare(
                "UPDATE produk_tani SET stok = stok + :jumlah WHERE id = :id_produk"
            );
            foreach ($details as $d) {
                $restoreStmt->execute([
                    ':jumlah'    => (int)$d['jumlah_barang_keluar'],
                    ':id_produk' => (int)$d['id_produk_tani']
                ]);
            }

            $delDetails = $this->conn->prepare("DELETE FROM barang_keluar_detail WHERE id_barang_keluar = :id");
            $delDetails->execute([':id' => $id]);

            $delHeader = $this->conn->prepare("DELETE FROM barang_keluar WHERE id = :id");
            $delHeader->execute([':id' => $id]);

            $this->conn->commit();
        } catch (Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    private function aggregateItems(array $items): array {
        $map = [];
        foreach ($items as $item) {
            $pid = (int)$item['id_produk_tani'];
            $qty = (int)$item['jumlah_barang_keluar'];
            $map[$pid] = ($map[$pid] ?? 0) + $qty;
        }
        return $map;
    }

    private function lockAndValidateStock(int $idProduk, int $requiredQty): void {
        $stmt = $this->conn->prepare(
            "SELECT id, nama_barang, stok FROM produk_tani WHERE id = :id FOR UPDATE"
        );
        $stmt->execute([':id' => $idProduk]);
        $prod = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$prod) {
            throw new Exception("Produk dengan ID {$idProduk} tidak ditemukan");
        }
        $stokSaatIni = (int)$prod['stok'];
        if ($stokSaatIni < $requiredQty) {
            throw new Exception(
                "Stok '{$prod['nama_barang']}' tidak mencukupi (tersedia: {$stokSaatIni}, diminta: {$requiredQty})"
            );
        }
    }

    private function formatHeaderWithItems(array $header, array $items): array {
        $id = (int)$header['id'];
        $produkList = [];
        $jumlahList = [];
        $totalQty = 0;

        foreach ($items as $it) {
            $produkList[] = $it['nama_barang'];
            $jumlahList[] = $it['jumlah_barang_keluar'] . ' ' . $it['nama_satuan'];
            $totalQty += (int)$it['jumlah_barang_keluar'];
        }

        return [
            'id'                     => $id,
            'no_transaksi'           => sprintf('BK-%03d', $id),
            'tanggal'                => $header['tanggal'],
            'id_jenis_barang_keluar' => (int)$header['id_jenis_barang_keluar'],
            'jenis_keluar'           => $header['jenis_keluar'],
            'keterangan'             => $header['keterangan'] ?? '',
            'produk_ringkasan'       => implode(', ', $produkList),
            'jumlah_ringkasan'       => implode(', ', $jumlahList),
            'total_qty'              => $totalQty,
            'items'                  => $items
        ];
    }
}

<?php
class Produk extends Model {
    public $id;
    public $kode_barang;
    public $nama_barang;
    public $id_kategori_produk;
    public $id_satuan;
    public $id_pemasok;
    public $stok = 0;
    public $stok_minimum = 0;

    public function __construct($db) {
        parent::__construct($db);
        $this->table = "produk_tani";
    }

    public function getAll(?string $search = null, ?int $limit = null, ?int $offset = null): array {
        $where = "";
        $params = [];

        if ($search !== null && trim($search) !== '') {
            $kw = '%' . trim($search) . '%';
            $where = "WHERE p.kode_barang LIKE :kw1
                         OR p.nama_barang LIKE :kw2
                         OR k.nama_kategori LIKE :kw3
                         OR pm.nama_pemasok LIKE :kw4
                         OR p.status_stok LIKE :kw5";
            $params[':kw1'] = $kw;
            $params[':kw2'] = $kw;
            $params[':kw3'] = $kw;
            $params[':kw4'] = $kw;
            $params[':kw5'] = $kw;
        }

        $limitClause = "";
        if ($limit !== null && $limit > 0) {
            $limitClause = " LIMIT " . (int)$limit;
            if ($offset !== null && $offset >= 0) {
                $limitClause .= " OFFSET " . (int)$offset;
            }
        }

        $query = "SELECT p.id,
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
                  FROM {$this->table} p
                  INNER JOIN kategori_produk k ON k.id = p.id_kategori_produk
                  INNER JOIN satuan s ON s.id = p.id_satuan
                  INNER JOIN pemasok pm ON pm.id = p.id_pemasok
                  {$where}
                  ORDER BY p.id ASC{$limitClause}";

        $rows = $this->executeQuery($query, $params)->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$row) {
            $row = $this->castRow($row);
        }
        return $rows;
    }

    public function getById(int $id): ?array {
        $query = "SELECT p.id,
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
                  FROM {$this->table} p
                  INNER JOIN kategori_produk k ON k.id = p.id_kategori_produk
                  INNER JOIN satuan s ON s.id = p.id_satuan
                  INNER JOIN pemasok pm ON pm.id = p.id_pemasok
                  WHERE p.id = :id LIMIT 1";
        $row = $this->executeQuery($query, [':id' => $id])->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->castRow($row) : null;
    }

    public function existsByKode(string $kodeBarang, ?int $excludeId = null): bool {
        if ($excludeId !== null) {
            $query = "SELECT COUNT(*) AS cnt FROM {$this->table}
                      WHERE kode_barang = :kode AND id <> :id";
            $row = $this->executeQuery($query, [
                ':kode' => $kodeBarang,
                ':id'   => $excludeId
            ])->fetch(PDO::FETCH_ASSOC);
        } else {
            $query = "SELECT COUNT(*) AS cnt FROM {$this->table} WHERE kode_barang = :kode";
            $row = $this->executeQuery($query, [':kode' => $kodeBarang])->fetch(PDO::FETCH_ASSOC);
        }
        return ((int)($row['cnt'] ?? 0)) > 0;
    }

    public function create(): int {
        $query = "INSERT INTO {$this->table}
                  (kode_barang, nama_barang, id_kategori_produk, id_satuan, id_pemasok, stok, stok_minimum)
                  VALUES (:kode_barang, :nama_barang, :id_kategori_produk, :id_satuan, :id_pemasok, :stok, :stok_minimum)";
        $this->executeQuery($query, [
            ':kode_barang'        => $this->kode_barang,
            ':nama_barang'        => $this->nama_barang,
            ':id_kategori_produk' => (int)$this->id_kategori_produk,
            ':id_satuan'          => (int)$this->id_satuan,
            ':id_pemasok'         => (int)$this->id_pemasok,
            ':stok'               => (int)$this->stok,
            ':stok_minimum'       => (int)$this->stok_minimum
        ]);
        $this->id = (int)$this->conn->lastInsertId();
        return $this->id;
    }

    public function update(): bool {
        $query = "UPDATE {$this->table}
                  SET kode_barang = :kode_barang,
                      nama_barang = :nama_barang,
                      id_kategori_produk = :id_kategori_produk,
                      id_satuan = :id_satuan,
                      id_pemasok = :id_pemasok,
                      stok = :stok,
                      stok_minimum = :stok_minimum
                  WHERE id = :id";
        $stmt = $this->executeQuery($query, [
            ':id'                 => (int)$this->id,
            ':kode_barang'        => $this->kode_barang,
            ':nama_barang'        => $this->nama_barang,
            ':id_kategori_produk' => (int)$this->id_kategori_produk,
            ':id_satuan'          => (int)$this->id_satuan,
            ':id_pemasok'         => (int)$this->id_pemasok,
            ':stok'               => (int)$this->stok,
            ':stok_minimum'       => (int)$this->stok_minimum
        ]);
        return $stmt->rowCount() >= 0;
    }

    public function isUsedInTransaksi(int $id): bool {
        $q1 = "SELECT COUNT(*) AS cnt FROM barang_keluar_detail WHERE id_produk_tani = :id";
        $c1 = (int)($this->executeQuery($q1, [':id' => $id])->fetch(PDO::FETCH_ASSOC)['cnt'] ?? 0);
        if ($c1 > 0) {
            return true;
        }
        $q2 = "SELECT COUNT(*) AS cnt FROM barang_masuk_detail WHERE id_produk_tani = :id";
        $c2 = (int)($this->executeQuery($q2, [':id' => $id])->fetch(PDO::FETCH_ASSOC)['cnt'] ?? 0);
        return $c2 > 0;
    }

    public function delete(int $id): bool {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->executeQuery($query, [':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    private function castRow(array $row): array {
        $row['id'] = (int)$row['id'];
        $row['id_kategori_produk'] = (int)$row['id_kategori_produk'];
        $row['id_satuan'] = (int)$row['id_satuan'];
        $row['id_pemasok'] = (int)$row['id_pemasok'];
        $row['stok'] = (int)$row['stok'];
        $row['stok_minimum'] = (int)$row['stok_minimum'];
        return $row;
    }
}

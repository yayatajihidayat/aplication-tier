<?php
class Kategori extends Model {
    public $id;
    public $nama_kategori;
    public $is_produk_tani = true;

    public function __construct($db) {
        parent::__construct($db);
        $this->table = "kategori_produk";
    }

    public function getAll(): array {
        $query = "SELECT id, nama_kategori, is_produk_tani
                  FROM {$this->table}
                  ORDER BY id ASC";
        $rows = $this->executeQuery($query)->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$row) {
            $row['id'] = (int)$row['id'];
            $row['is_produk_tani'] = (bool)$row['is_produk_tani'];
        }
        return $rows;
    }

    public function getById(int $id): ?array {
        $query = "SELECT id, nama_kategori, is_produk_tani
                  FROM {$this->table}
                  WHERE id = :id LIMIT 1";
        $row = $this->executeQuery($query, [':id' => $id])->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $row['id'] = (int)$row['id'];
        $row['is_produk_tani'] = (bool)$row['is_produk_tani'];
        return $row;
    }

    public function create(): int {
        $query = "INSERT INTO {$this->table} (nama_kategori, is_produk_tani)
                  VALUES (:nama_kategori, :is_produk_tani)";
        $this->executeQuery($query, [
            ':nama_kategori'  => $this->nama_kategori,
            ':is_produk_tani' => (bool)$this->is_produk_tani
        ]);
        $this->id = (int)$this->conn->lastInsertId();
        return $this->id;
    }

    public function update(): bool {
        $query = "UPDATE {$this->table}
                  SET nama_kategori = :nama_kategori,
                      is_produk_tani = :is_produk_tani
                  WHERE id = :id";
        $stmt = $this->executeQuery($query, [
            ':id'             => (int)$this->id,
            ':nama_kategori'  => $this->nama_kategori,
            ':is_produk_tani' => (bool)$this->is_produk_tani
        ]);
        return $stmt->rowCount() >= 0;
    }

    public function isUsedByProduk(int $id): bool {
        $query = "SELECT COUNT(*) AS cnt FROM produk_tani WHERE id_kategori_produk = :id";
        $row = $this->executeQuery($query, [':id' => $id])->fetch(PDO::FETCH_ASSOC);
        return ((int)($row['cnt'] ?? 0)) > 0;
    }

    public function delete(int $id): bool {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->executeQuery($query, [':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}

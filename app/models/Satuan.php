<?php
class Satuan extends Model {
    public $id;
    public $nama_satuan;

    public function __construct($db) {
        parent::__construct($db);
        $this->table = "satuan";
    }

    public function getAll(): array {
        $query = "SELECT id, nama_satuan FROM {$this->table} ORDER BY id ASC";
        $rows = $this->executeQuery($query)->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$row) {
            $row['id'] = (int)$row['id'];
        }
        return $rows;
    }

    public function getById(int $id): ?array {
        $query = "SELECT id, nama_satuan FROM {$this->table} WHERE id = :id LIMIT 1";
        $row = $this->executeQuery($query, [':id' => $id])->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $row['id'] = (int)$row['id'];
        return $row;
    }

    public function create(): int {
        $query = "INSERT INTO {$this->table} (nama_satuan) VALUES (:nama_satuan)";
        $this->executeQuery($query, [':nama_satuan' => $this->nama_satuan]);
        $this->id = (int)$this->conn->lastInsertId();
        return $this->id;
    }

    public function update(): bool {
        $query = "UPDATE {$this->table}
                  SET nama_satuan = :nama_satuan
                  WHERE id = :id";
        $stmt = $this->executeQuery($query, [
            ':id'          => (int)$this->id,
            ':nama_satuan' => $this->nama_satuan
        ]);
        return $stmt->rowCount() >= 0;
    }

    public function isUsedByProduk(int $id): bool {
        $query = "SELECT COUNT(*) AS cnt FROM produk_tani WHERE id_satuan = :id";
        $row = $this->executeQuery($query, [':id' => $id])->fetch(PDO::FETCH_ASSOC);
        return ((int)($row['cnt'] ?? 0)) > 0;
    }

    public function delete(int $id): bool {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->executeQuery($query, [':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}

<?php
class JenisBarangKeluar extends Model {
    public function __construct($db) {
        parent::__construct($db);
        $this->table = "jenis_barang_keluar";
    }

    public function getAll(): array {
        $query = "SELECT id, keterangan FROM {$this->table} ORDER BY id ASC";
        $rows = $this->executeQuery($query)->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$row) {
            $row['id'] = (int)$row['id'];
        }
        return $rows;
    }

    public function getById(int $id): ?array {
        $query = "SELECT id, keterangan FROM {$this->table} WHERE id = :id LIMIT 1";
        $row = $this->executeQuery($query, [':id' => $id])->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $row['id'] = (int)$row['id'];
        return $row;
    }
}

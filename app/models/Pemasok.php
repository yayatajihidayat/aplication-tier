<?php
class Pemasok extends Model {
    public $id;
    public $kode_pemasok;
    public $nama_pemasok;
    public $kontak_person;
    public $no_telepon;
    public $email;
    public $alamat;
    public $active = true;

    public function __construct($db) {
        parent::__construct($db);
        $this->table = "pemasok";
    }

    public function getAll(): array {
        $query = "SELECT id, kode_pemasok, nama_pemasok, kontak_person, no_telepon, email, alamat, active
                  FROM {$this->table}
                  ORDER BY id ASC";
        $rows = $this->executeQuery($query)->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$row) {
            $row['id'] = (int)$row['id'];
            $row['active'] = (bool)$row['active'];
        }
        return $rows;
    }

    public function getById(int $id): ?array {
        $query = "SELECT id, kode_pemasok, nama_pemasok, kontak_person, no_telepon, email, alamat, active
                  FROM {$this->table}
                  WHERE id = :id LIMIT 1";
        $row = $this->executeQuery($query, [':id' => $id])->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $row['id'] = (int)$row['id'];
        $row['active'] = (bool)$row['active'];
        return $row;
    }

    public function create(): int {
        $query = "INSERT INTO {$this->table}
                  (kode_pemasok, nama_pemasok, kontak_person, no_telepon, email, alamat, active)
                  VALUES (:kode_pemasok, :nama_pemasok, :kontak_person, :no_telepon, :email, :alamat, :active)";
        $this->executeQuery($query, [
            ':kode_pemasok'  => $this->kode_pemasok,
            ':nama_pemasok'  => $this->nama_pemasok,
            ':kontak_person' => $this->kontak_person,
            ':no_telepon'    => $this->no_telepon,
            ':email'         => $this->email,
            ':alamat'        => $this->alamat,
            ':active'        => (bool)$this->active
        ]);
        $this->id = (int)$this->conn->lastInsertId();
        return $this->id;
    }

    public function update(): bool {
        $query = "UPDATE {$this->table}
                  SET kode_pemasok = :kode_pemasok,
                      nama_pemasok = :nama_pemasok,
                      kontak_person = :kontak_person,
                      no_telepon = :no_telepon,
                      email = :email,
                      alamat = :alamat,
                      active = :active
                  WHERE id = :id";
        $stmt = $this->executeQuery($query, [
            ':id'            => (int)$this->id,
            ':kode_pemasok'  => $this->kode_pemasok,
            ':nama_pemasok'  => $this->nama_pemasok,
            ':kontak_person' => $this->kontak_person,
            ':no_telepon'    => $this->no_telepon,
            ':email'         => $this->email,
            ':alamat'        => $this->alamat,
            ':active'        => (bool)$this->active
        ]);
        return $stmt->rowCount() >= 0;
    }

    public function delete(int $id): bool {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->executeQuery($query, [':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}

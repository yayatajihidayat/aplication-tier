<?php
class PemasokService extends Service {
    private $pemasok;

    public function __construct(Pemasok $pemasok) {
        $this->pemasok = $pemasok;
    }

    public function getAll(): array {
        return $this->pemasok->getAll();
    }

    public function getById(int $id): ?array {
        return $this->pemasok->getById($id);
    }

    public function create(array $input): array {
        $this->validateRequired($input, ['kode_pemasok', 'nama_pemasok']);
        $this->pemasok->kode_pemasok = $this->sanitizeText($input['kode_pemasok']);
        $this->pemasok->nama_pemasok = $this->sanitizeText($input['nama_pemasok']);
        $this->pemasok->kontak_person = $this->sanitizeText($input['kontak_person'] ?? null);
        $this->pemasok->no_telepon = $this->sanitizeText($input['no_telepon'] ?? null);
        $this->pemasok->email = $this->sanitizeText($input['email'] ?? null);
        $this->pemasok->alamat = $this->sanitizeText($input['alamat'] ?? null);
        $this->pemasok->active = isset($input['active']) ? (bool)$input['active'] : true;

        $newId = $this->pemasok->create();
        $created = $this->pemasok->getById($newId);
        $this->notifyRealTime('pemasok_updated', ['action' => 'create', 'data' => $created]);
        return $created;
    }

    public function update(int $id, array $input): array {
        if (!$this->pemasok->getById($id)) {
            throw new Exception('Data pemasok tidak ditemukan');
        }
        $this->validateRequired($input, ['kode_pemasok', 'nama_pemasok']);
        $this->pemasok->id = $id;
        $this->pemasok->kode_pemasok = $this->sanitizeText($input['kode_pemasok']);
        $this->pemasok->nama_pemasok = $this->sanitizeText($input['nama_pemasok']);
        $this->pemasok->kontak_person = $this->sanitizeText($input['kontak_person'] ?? null);
        $this->pemasok->no_telepon = $this->sanitizeText($input['no_telepon'] ?? null);
        $this->pemasok->email = $this->sanitizeText($input['email'] ?? null);
        $this->pemasok->alamat = $this->sanitizeText($input['alamat'] ?? null);
        $this->pemasok->active = isset($input['active']) ? (bool)$input['active'] : true;

        $this->pemasok->update();
        $updated = $this->pemasok->getById($id);
        $this->notifyRealTime('pemasok_updated', ['action' => 'update', 'data' => $updated]);
        return $updated;
    }

    public function delete(int $id): void {
        if (!$this->pemasok->delete($id)) {
            throw new Exception('Gagal menghapus data pemasok');
        }
        $this->notifyRealTime('pemasok_updated', ['action' => 'delete', 'id' => $id]);
    }
}

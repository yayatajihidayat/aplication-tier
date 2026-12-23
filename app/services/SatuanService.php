<?php
class SatuanService extends Service {
    private $satuan;

    public function __construct(Satuan $satuan) {
        $this->satuan = $satuan;
    }

    public function getAll(): array {
        return $this->satuan->getAll();
    }

    public function getById(int $id): ?array {
        return $this->satuan->getById($id);
    }

    public function create(array $input): array {
        $this->validateRequired($input, ['nama_satuan']);
        $this->satuan->nama_satuan = $this->sanitizeText($input['nama_satuan']);

        $newId = $this->satuan->create();
        $created = $this->satuan->getById($newId);
        $this->notifyRealTime('satuan_updated', ['action' => 'create', 'data' => $created]);
        return $created;
    }

    public function update(int $id, array $input): array {
        if (!$this->satuan->getById($id)) {
            throw new Exception('Data satuan tidak ditemukan');
        }
        $this->validateRequired($input, ['nama_satuan']);
        $this->satuan->id = $id;
        $this->satuan->nama_satuan = $this->sanitizeText($input['nama_satuan']);

        $this->satuan->update();
        $updated = $this->satuan->getById($id);
        $this->notifyRealTime('satuan_updated', ['action' => 'update', 'data' => $updated]);
        return $updated;
    }

    public function delete(int $id): void {
        if (!$this->satuan->getById($id)) {
            throw new Exception('Data satuan tidak ditemukan');
        }
        if ($this->satuan->isUsedByProduk($id)) {
            throw new Exception('Satuan tidak dapat dihapus karena masih digunakan oleh data produk');
        }
        if (!$this->satuan->delete($id)) {
            throw new Exception('Gagal menghapus data satuan');
        }
        $this->notifyRealTime('satuan_updated', ['action' => 'delete', 'id' => $id]);
    }
}

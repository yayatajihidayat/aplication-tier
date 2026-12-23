<?php
class KategoriService extends Service {
    private $kategori;

    public function __construct(Kategori $kategori) {
        $this->kategori = $kategori;
    }

    public function getAll(): array {
        return $this->kategori->getAll();
    }

    public function getById(int $id): ?array {
        return $this->kategori->getById($id);
    }

    public function create(array $input): array {
        $this->validateRequired($input, ['nama_kategori']);
        $this->kategori->nama_kategori = $this->sanitizeText($input['nama_kategori']);
        $this->kategori->is_produk_tani = isset($input['is_produk_tani']) ? (bool)$input['is_produk_tani'] : true;

        $newId = $this->kategori->create();
        $created = $this->kategori->getById($newId);
        $this->notifyRealTime('kategori_updated', ['action' => 'create', 'data' => $created]);
        return $created;
    }

    public function update(int $id, array $input): array {
        if (!$this->kategori->getById($id)) {
            throw new Exception('Data kategori tidak ditemukan');
        }
        $this->validateRequired($input, ['nama_kategori']);
        $this->kategori->id = $id;
        $this->kategori->nama_kategori = $this->sanitizeText($input['nama_kategori']);
        $this->kategori->is_produk_tani = isset($input['is_produk_tani']) ? (bool)$input['is_produk_tani'] : true;

        $this->kategori->update();
        $updated = $this->kategori->getById($id);
        $this->notifyRealTime('kategori_updated', ['action' => 'update', 'data' => $updated]);
        return $updated;
    }

    public function delete(int $id): void {
        if (!$this->kategori->getById($id)) {
            throw new Exception('Data kategori tidak ditemukan');
        }
        if ($this->kategori->isUsedByProduk($id)) {
            throw new Exception('Kategori tidak dapat dihapus karena masih digunakan oleh data produk');
        }
        if (!$this->kategori->delete($id)) {
            throw new Exception('Gagal menghapus data kategori');
        }
        $this->notifyRealTime('kategori_updated', ['action' => 'delete', 'id' => $id]);
    }
}

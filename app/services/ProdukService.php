<?php
class ProdukService extends Service {
    private $produk;

    public function __construct(Produk $produk) {
        $this->produk = $produk;
    }

    public function getAll(?string $search = null, ?int $limit = null, ?int $offset = null): array {
        return $this->produk->getAll($search, $limit, $offset);
    }

    public function getById(int $id): ?array {
        return $this->produk->getById($id);
    }

    public function create(array $input): array {
        $this->validateRequired($input, [
            'kode_barang',
            'nama_barang',
            'id_kategori_produk',
            'id_satuan',
            'id_pemasok'
        ]);

        $kode = strtoupper($this->sanitizeText($input['kode_barang']));
        if ($this->produk->existsByKode($kode)) {
            throw new Exception("Kode produk '{$kode}' sudah terdaftar");
        }

        $stok = isset($input['stok']) ? (int)$input['stok'] : 0;
        $stokMin = isset($input['stok_minimum']) ? (int)$input['stok_minimum'] : 0;
        if ($stok < 0 || $stokMin < 0) {
            throw new Exception("Stok dan stok minimum tidak boleh bernilai negatif");
        }

        $this->produk->kode_barang = $kode;
        $this->produk->nama_barang = $this->sanitizeText($input['nama_barang']);
        $this->produk->id_kategori_produk = (int)$input['id_kategori_produk'];
        $this->produk->id_satuan = (int)$input['id_satuan'];
        $this->produk->id_pemasok = (int)$input['id_pemasok'];
        $this->produk->stok = $stok;
        $this->produk->stok_minimum = $stokMin;

        $newId = $this->produk->create();
        $created = $this->produk->getById($newId);
        $this->notifyRealTime('produk_updated', ['action' => 'create', 'data' => $created]);
        return $created;
    }

    public function update(int $id, array $input): array {
        $existing = $this->produk->getById($id);
        if (!$existing) {
            throw new Exception("Data produk tidak ditemukan");
        }

        $this->validateRequired($input, [
            'kode_barang',
            'nama_barang',
            'id_kategori_produk',
            'id_satuan',
            'id_pemasok'
        ]);

        $kode = strtoupper($this->sanitizeText($input['kode_barang']));
        if ($this->produk->existsByKode($kode, $id)) {
            throw new Exception("Kode produk '{$kode}' sudah digunakan oleh produk lain");
        }

        $stok = array_key_exists('stok', $input) ? (int)$input['stok'] : (int)$existing['stok'];
        $stokMin = array_key_exists('stok_minimum', $input) ? (int)$input['stok_minimum'] : (int)$existing['stok_minimum'];
        if ($stok < 0 || $stokMin < 0) {
            throw new Exception("Stok dan stok minimum tidak boleh bernilai negatif");
        }

        $this->produk->id = $id;
        $this->produk->kode_barang = $kode;
        $this->produk->nama_barang = $this->sanitizeText($input['nama_barang']);
        $this->produk->id_kategori_produk = (int)$input['id_kategori_produk'];
        $this->produk->id_satuan = (int)$input['id_satuan'];
        $this->produk->id_pemasok = (int)$input['id_pemasok'];
        $this->produk->stok = $stok;
        $this->produk->stok_minimum = $stokMin;

        $this->produk->update();
        $updated = $this->produk->getById($id);
        $this->notifyRealTime('produk_updated', ['action' => 'update', 'data' => $updated]);
        return $updated;
    }

    public function delete(int $id): void {
        if (!$this->produk->getById($id)) {
            throw new Exception("Data produk tidak ditemukan");
        }
        if ($this->produk->isUsedInTransaksi($id)) {
            throw new Exception("Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi keluar/masuk");
        }
        if (!$this->produk->delete($id)) {
            throw new Exception("Gagal menghapus data produk");
        }
        $this->notifyRealTime('produk_updated', ['action' => 'delete', 'id' => $id]);
    }
}

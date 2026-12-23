<?php
class GudangService {
    private GudangModel $model;

    public function __construct(GudangModel $model) {
        $this->model = $model;
    }

    public function getDashboardSummary(int $limit = 10): array {
        return $this->model->getDashboardSummary($limit);
    }

    public function getKategoriProduk(): array {
        return $this->model->getKategoriProduk();
    }

    public function getSatuanList(): array {
        return $this->model->getSatuanList();
    }

    public function getPemasokList(): array {
        return $this->model->getPemasokList();
    }

    public function getStokSaatIni(?string $kategori = null, ?string $status = null): array {
        return $this->model->getStokSaatIni($kategori, $status);
    }

    public function createProduk(array $input): array {
        $this->validateProdukInput($input);
        $clean = $this->sanitizeProduk($input);
        $newId = $this->model->createProduk($clean);
        $clean['id'] = $newId;

        $this->notifyRealTime('stok_updated', ['action' => 'create', 'data' => $clean]);
        return $clean;
    }

    public function updateProduk(int $id, array $input): void {
        $this->validateProdukInput($input);
        $clean = $this->sanitizeProduk($input);
        $this->model->updateProduk($id, $clean);

        $this->notifyRealTime('stok_updated', ['action' => 'update', 'id' => $id]);
    }

    public function deleteProduk(int $id): void {
        if (!$this->model->deleteProduk($id)) {
            throw new Exception('Data produk tidak ditemukan atau sudah terhapus');
        }
        $this->notifyRealTime('stok_updated', ['action' => 'delete', 'id' => $id]);
    }

    public function getLaporanStok(?string $dari = null, ?string $sampai = null): array {
        return $this->model->getLaporanStok($dari, $sampai);
    }

    private function validateProdukInput(array $input): void {
        $required = ['kode_barang', 'nama_barang', 'id_kategori_produk', 'id_satuan', 'id_pemasok'];
        $missing = [];
        foreach ($required as $field) {
            if (!isset($input[$field]) || trim((string) $input[$field]) === '') {
                $missing[] = $field;
            }
        }
        if (!empty($missing)) {
            throw new Exception('Field wajib: ' . implode(', ', $missing));
        }
        if ((int) ($input['stok'] ?? 0) < 0 || (int) ($input['stok_minimum'] ?? 0) < 0) {
            throw new Exception('Stok dan stok minimum tidak boleh bernilai negatif');
        }
    }

    private function sanitizeProduk(array $input): array {
        return [
            'kode_barang' => htmlspecialchars(strip_tags(trim((string) $input['kode_barang'])), ENT_QUOTES, 'UTF-8'),
            'nama_barang' => htmlspecialchars(strip_tags(trim((string) $input['nama_barang'])), ENT_QUOTES, 'UTF-8'),
            'id_kategori_produk' => (int) $input['id_kategori_produk'],
            'id_satuan' => (int) $input['id_satuan'],
            'id_pemasok' => (int) $input['id_pemasok'],
            'stok' => (int) ($input['stok'] ?? 0),
            'stok_minimum' => (int) ($input['stok_minimum'] ?? 0),
        ];
    }

    public function notifyRealTime(string $event, array $data = []): void {
        $payload = json_encode(['event' => $event, 'data' => $data]);
        $options = [
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json\r\n" .
                    "Content-Length: " . strlen($payload) . "\r\n",
                'content' => $payload,
                'timeout' => 3.0,
                'ignore_errors' => true,
            ]
        ];
        $context = stream_context_create($options);
        @file_get_contents(Config::$WS_NOTIFY_URL, false, $context);
    }
}

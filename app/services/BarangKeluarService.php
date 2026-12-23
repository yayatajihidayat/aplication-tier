<?php
class BarangKeluarService extends Service {
    private $barangKeluar;

    public function __construct(BarangKeluar $barangKeluar) {
        $this->barangKeluar = $barangKeluar;
    }

    public function getAll(): array {
        return $this->barangKeluar->getAll();
    }

    public function getById(int $id): ?array {
        return $this->barangKeluar->getById($id);
    }

    public function create(array $input): array {
        $parsed = $this->parseAndValidatePayload($input);
        $newId = $this->barangKeluar->createTransaction(
            $parsed['tanggal'],
            $parsed['id_jenis_barang_keluar'],
            $parsed['keterangan'],
            $parsed['items']
        );

        $created = $this->barangKeluar->getById($newId);
        $this->notifyRealTime('barang_keluar_updated', ['action' => 'create', 'data' => $created]);
        $this->notifyRealTime('produk_updated', ['action' => 'stock_changed', 'source' => 'barang_keluar']);
        return $created;
    }

    public function update(int $id, array $input): array {
        $parsed = $this->parseAndValidatePayload($input);
        $this->barangKeluar->updateTransaction(
            $id,
            $parsed['tanggal'],
            $parsed['id_jenis_barang_keluar'],
            $parsed['keterangan'],
            $parsed['items']
        );

        $updated = $this->barangKeluar->getById($id);
        $this->notifyRealTime('barang_keluar_updated', ['action' => 'update', 'data' => $updated]);
        $this->notifyRealTime('produk_updated', ['action' => 'stock_changed', 'source' => 'barang_keluar']);
        return $updated;
    }

    public function delete(int $id): void {
        $this->barangKeluar->deleteTransaction($id);
        $this->notifyRealTime('barang_keluar_updated', ['action' => 'delete', 'id' => $id]);
        $this->notifyRealTime('produk_updated', ['action' => 'stock_changed', 'source' => 'barang_keluar']);
    }

    private function parseAndValidatePayload(array $input): array {
        $this->validateRequired($input, ['tanggal', 'id_jenis_barang_keluar']);
        $tanggal = $this->sanitizeText($input['tanggal']);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            throw new Exception("Format tanggal harus YYYY-MM-DD");
        }

        $idJenis = (int)$input['id_jenis_barang_keluar'];
        if ($idJenis <= 0) {
            throw new Exception("Jenis barang keluar wajib dipilih");
        }

        $keterangan = isset($input['keterangan']) ? $this->sanitizeText($input['keterangan']) : '';

        // Dukung multi-item ('items' array) maupun single-item ('id_produk_tani' + 'jumlah_barang_keluar')
        $items = [];
        if (!empty($input['items']) && is_array($input['items'])) {
            foreach ($input['items'] as $idx => $item) {
                $pid = (int)($item['id_produk_tani'] ?? 0);
                $qty = (int)($item['jumlah_barang_keluar'] ?? 0);
                if ($pid <= 0 || $qty <= 0) {
                    throw new Exception("Item ke-" . ($idx + 1) . " memiliki produk atau jumlah tidak valid");
                }
                $items[] = [
                    'id_produk_tani'       => $pid,
                    'jumlah_barang_keluar' => $qty
                ];
            }
        } elseif (isset($input['id_produk_tani'], $input['jumlah_barang_keluar'])) {
            $pid = (int)$input['id_produk_tani'];
            $qty = (int)$input['jumlah_barang_keluar'];
            if ($pid <= 0 || $qty <= 0) {
                throw new Exception("Produk dan jumlah barang keluar (> 0) wajib diisi");
            }
            $items[] = [
                'id_produk_tani'       => $pid,
                'jumlah_barang_keluar' => $qty
            ];
        }

        if (empty($items)) {
            throw new Exception("Minimal 1 item produk harus ditambahkan pada transaksi Barang Keluar");
        }

        return [
            'tanggal'                => $tanggal,
            'id_jenis_barang_keluar' => $idJenis,
            'keterangan'             => $keterangan,
            'items'                  => $items
        ];
    }
}

<?php
class BarangKeluarController extends Controller {
    private $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new BarangKeluarService(new BarangKeluar($db));
    }

    public function index(): void {
        try {
            $this->success($this->service->getAll(), 'Riwayat barang keluar berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil riwayat barang keluar: ' . $e->getMessage(), 500);
        }
    }

    public function show(int $id): void {
        try {
            $result = $this->service->getById($id);
            if ($result) {
                $this->success($result, 'Detail barang keluar ditemukan');
            } else {
                $this->error('Transaksi barang keluar tidak ditemukan', 404);
            }
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    public function create(): void {
        $input = $this->getJsonInput();
        if (!$input) {
            $this->error('Payload JSON tidak valid', 400);
        }
        try {
            $created = $this->service->create($input);
            $this->success($created, 'Transaksi barang keluar berhasil disimpan', 201);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 400);
        }
    }

    public function update(int $id): void {
        $input = $this->getJsonInput();
        if (!$input) {
            $this->error('Payload JSON tidak valid', 400);
        }
        try {
            $updated = $this->service->update($id, $input);
            $this->success($updated, 'Transaksi barang keluar berhasil diperbarui');
        } catch (Exception $e) {
            $this->error($e->getMessage(), 400);
        }
    }

    public function delete(int $id): void {
        try {
            $this->service->delete($id);
            $this->success(null, 'Transaksi barang keluar berhasil dihapus & stok dikembalikan');
        } catch (Exception $e) {
            $this->error($e->getMessage(), 400);
        }
    }
}

<?php
class KategoriController extends Controller {
    private $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new KategoriService(new Kategori($db));
    }

    public function index(): void {
        try {
            $this->success($this->service->getAll(), 'Data kategori berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil data kategori: ' . $e->getMessage(), 500);
        }
    }

    public function show(int $id): void {
        try {
            $result = $this->service->getById($id);
            if ($result) {
                $this->success($result, 'Data kategori ditemukan');
            } else {
                $this->error('Data kategori tidak ditemukan', 404);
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
            $this->success($created, 'Kategori berhasil ditambahkan', 201);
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
            $this->success($updated, 'Kategori berhasil diperbarui');
        } catch (Exception $e) {
            $this->error($e->getMessage(), 400);
        }
    }

    public function delete(int $id): void {
        try {
            $this->service->delete($id);
            $this->success(null, 'Kategori berhasil dihapus');
        } catch (Exception $e) {
            $this->error($e->getMessage(), 400);
        }
    }
}

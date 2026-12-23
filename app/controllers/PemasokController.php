<?php
class PemasokController extends Controller {
    private $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new PemasokService(new Pemasok($db));
    }

    public function index(): void {
        try {
            $this->success($this->service->getAll(), 'Data pemasok berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil data pemasok: ' . $e->getMessage(), 500);
        }
    }

    public function show(int $id): void {
        try {
            $result = $this->service->getById($id);
            if ($result) {
                $this->success($result, 'Data pemasok ditemukan');
            } else {
                $this->error('Data pemasok tidak ditemukan', 404);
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
            $this->success($created, 'Pemasok berhasil ditambahkan', 201);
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
            $this->success($updated, 'Pemasok berhasil diperbarui');
        } catch (Exception $e) {
            $this->error($e->getMessage(), 400);
        }
    }

    public function delete(int $id): void {
        try {
            $this->service->delete($id);
            $this->success(null, 'Pemasok berhasil dihapus');
        } catch (Exception $e) {
            $this->error($e->getMessage(), 400);
        }
    }
}

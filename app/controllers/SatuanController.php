<?php
class SatuanController extends Controller {
    private $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new SatuanService(new Satuan($db));
    }

    public function index(): void {
        try {
            $this->success($this->service->getAll(), 'Data satuan berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil data satuan: ' . $e->getMessage(), 500);
        }
    }

    public function show(int $id): void {
        try {
            $result = $this->service->getById($id);
            if ($result) {
                $this->success($result, 'Data satuan ditemukan');
            } else {
                $this->error('Data satuan tidak ditemukan', 404);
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
            $this->success($created, 'Satuan berhasil ditambahkan', 201);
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
            $this->success($updated, 'Satuan berhasil diperbarui');
        } catch (Exception $e) {
            $this->error($e->getMessage(), 400);
        }
    }

    public function delete(int $id): void {
        try {
            $this->service->delete($id);
            $this->success(null, 'Satuan berhasil dihapus');
        } catch (Exception $e) {
            $this->error($e->getMessage(), 400);
        }
    }
}

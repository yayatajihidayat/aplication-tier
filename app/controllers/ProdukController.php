<?php
class ProdukController extends Controller {
    private $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new ProdukService(new Produk($db));
    }

    public function index(): void {
        try {
            $search = isset($_GET['search']) ? (string)$_GET['search'] : null;
            $limit = isset($_GET['limit']) && is_numeric($_GET['limit']) ? (int)$_GET['limit'] : null;
            $offset = isset($_GET['offset']) && is_numeric($_GET['offset']) ? (int)$_GET['offset'] : null;

            $data = $this->service->getAll($search, $limit, $offset);
            $this->success($data, 'Data produk berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil data produk: ' . $e->getMessage(), 500);
        }
    }

    public function show(int $id): void {
        try {
            $result = $this->service->getById($id);
            if ($result) {
                $this->success($result, 'Data produk ditemukan');
            } else {
                $this->error('Data produk tidak ditemukan', 404);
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
            $this->success($created, 'Produk berhasil ditambahkan', 201);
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
            $this->success($updated, 'Produk berhasil diperbarui');
        } catch (Exception $e) {
            $this->error($e->getMessage(), 400);
        }
    }

    public function delete(int $id): void {
        try {
            $this->service->delete($id);
            $this->success(null, 'Produk berhasil dihapus');
        } catch (Exception $e) {
            $this->error($e->getMessage(), 400);
        }
    }
}

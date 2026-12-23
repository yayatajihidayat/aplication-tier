<?php

declare(strict_types=1);

class StokMenipisController
{
    private GudangModel $model;

    public function __construct(GudangModel $model)
    {
        $this->model = $model;
    }

    public function index(): void
    {
        $kategori = isset($_GET['kategori']) ? trim((string) $_GET['kategori']) : null;
        $status = isset($_GET['status']) ? trim((string) $_GET['status']) : null;
        $data = $this->model->getStokMenipis($kategori, $status);
        Response::success($data, 'Data stok menipis berhasil dimuat');
    }

    public function kategori(): void
    {
        $data = $this->model->getKategoriProduk();
        Response::success($data, 'Data kategori produk berhasil dimuat');
    }
}

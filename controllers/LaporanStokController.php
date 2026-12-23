<?php

declare(strict_types=1);

class LaporanStokController
{
    private GudangModel $model;

    public function __construct(GudangModel $model)
    {
        $this->model = $model;
    }

    public function index(): void
    {
        $dari = isset($_GET['dari']) ? trim((string) $_GET['dari']) : null;
        $sampai = isset($_GET['sampai']) ? trim((string) $_GET['sampai']) : null;

        if ($dari !== null && $dari !== '' && !$this->isValidIsoDate($dari)) {
            Response::error('Parameter "dari" harus berformat YYYY-MM-DD', 400);
            return;
        }

        if ($sampai !== null && $sampai !== '' && !$this->isValidIsoDate($sampai)) {
            Response::error('Parameter "sampai" harus berformat YYYY-MM-DD', 400);
            return;
        }

        $data = $this->model->getLaporanStok($dari, $sampai);
        Response::success($data, 'Data laporan rekap stok berhasil dimuat');
    }

    private function isValidIsoDate(string $date): bool
    {
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        return $dt !== false && $dt->format('Y-m-d') === $date;
    }
}

<?php

declare(strict_types=1);

class DashboardController
{
    private GudangModel $model;

    public function __construct(GudangModel $model)
    {
        $this->model = $model;
    }

    public function index(): void
    {
        $limit = isset($_GET['limit']) ? max(1, min(50, (int) $_GET['limit'])) : 10;
        $data = $this->model->getDashboardSummary($limit);
        Response::success($data, 'Data dashboard berhasil dimuat');
    }
}

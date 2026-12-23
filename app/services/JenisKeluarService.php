<?php
class JenisKeluarService extends Service {
    private $jenisModel;

    public function __construct(JenisBarangKeluar $jenisModel) {
        $this->jenisModel = $jenisModel;
    }

    public function getAll(): array {
        return $this->jenisModel->getAll();
    }

    public function getById(int $id): ?array {
        return $this->jenisModel->getById($id);
    }
}

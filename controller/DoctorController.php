<?php
require_once __DIR__ . '/../modelo/Odontologo.php';

class DoctorController {
    private $model;

    public function __construct(PDO $pdo) {
        $this->model = new Odontologo($pdo);
    }

    public function getAll(): array {
        return $this->model->getAll();
    }

    public function getActiveCount(): int {
        return $this->model->getActiveCount();
    }

    public function getActive(): array {
        return $this->model->getActive();
    }

    public function create(array $data): bool {
        return $this->model->create($data);
    }
}

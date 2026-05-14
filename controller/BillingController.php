<?php
require_once __DIR__ . '/../modelo/Pago.php';

class BillingController {
    private $model;

    public function __construct(PDO $pdo) {
        $this->model = new Pago($pdo);
    }

    public function getAll(): array {
        return $this->model->getAll();
    }

    public function getTotals(): array {
        return $this->model->getTotals();
    }

    public function getMethodDistribution(): array {
        return $this->model->getMethodDistribution();
    }
}

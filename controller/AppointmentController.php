<?php
require_once __DIR__ . '/../modelo/Cita.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/Odontologo.php';
require_once __DIR__ . '/../modelo/Servicio.php';

class AppointmentController {
    private $model;
    private $pacienteModel;
    private $doctorModel;
    private $serviceModel;

    public function __construct(PDO $pdo) {
        $this->model = new Cita($pdo);
        $this->pacienteModel = new Paciente($pdo);
        $this->doctorModel = new Odontologo($pdo);
        $this->serviceModel = new Servicio($pdo);
    }

    public function getAll(): array {
        return $this->model->getAll();
    }

    public function getCounts(): array {
        return $this->model->getCounts();
    }

    public function getPacientesActivos(): array {
        return $this->pacienteModel->getActive();
    }

    public function getDoctoresActivos(): array {
        return $this->doctorModel->getActive();
    }

    public function getServiciosActivos(): array {
        return $this->serviceModel->getActive();
    }

    public function create(array $data): bool {
        return $this->model->create($data);
    }
}

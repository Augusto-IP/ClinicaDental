<?php
class Paciente {
    private $db;

    public function __construct(PDO $pdo) {
        $this->db = $pdo;
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT id, dni, nombre, apellido, telefono, estado FROM pacientes ORDER BY estado DESC, nombre ASC");
        return $stmt->fetchAll();
    }

    public function getActiveCount(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM pacientes WHERE estado = 1");
        return (int) $stmt->fetchColumn();
    }

    public function getActive(): array {
        $stmt = $this->db->query("SELECT id, dni, nombre, apellido, telefono FROM pacientes WHERE estado = 1 ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    public function create(array $data): bool {
        $sql = "INSERT INTO pacientes (dni, nombre, apellido, telefono) VALUES (:dni, :nombre, :apellido, :telefono)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':dni' => trim($data['dni'] ?? ''),
            ':nombre' => trim($data['nombre'] ?? ''),
            ':apellido' => trim($data['apellido'] ?? ''),
            ':telefono' => trim($data['telefono'] ?? ''),
        ]);
    }
}

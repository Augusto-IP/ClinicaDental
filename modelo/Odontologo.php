<?php
class Odontologo {
    private $db;

    public function __construct(PDO $pdo) {
        $this->db = $pdo;
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT id, nombre, especialidad, telefono, estado FROM odontologos ORDER BY estado DESC, nombre ASC");
        return $stmt->fetchAll();
    }

    public function getActiveCount(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM odontologos WHERE estado = 1");
        return (int) $stmt->fetchColumn();
    }

    public function getActive(): array {
        $stmt = $this->db->query("SELECT id, nombre, especialidad, telefono FROM odontologos WHERE estado = 1 ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    public function create(array $data): bool {
        $sql = "INSERT INTO odontologos (nombre, especialidad, telefono) VALUES (:nombre, :especialidad, :telefono)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => trim($data['nombre'] ?? ''),
            ':especialidad' => trim($data['especialidad'] ?? ''),
            ':telefono' => trim($data['telefono'] ?? ''),
        ]);
    }
}

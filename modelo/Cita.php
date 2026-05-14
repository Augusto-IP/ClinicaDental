<?php
class Cita {
    private $db;

    public function __construct(PDO $pdo) {
        $this->db = $pdo;
    }

    public function getAll(): array {
        $sql = "SELECT c.id, c.fecha, c.hora, c.estado_cita, p.nombre AS paciente_nombre, p.apellido AS paciente_apellido, o.nombre AS doctor_nombre, s.nombre AS servicio_nombre
                FROM citas c
                JOIN pacientes p ON c.paciente_id = p.id
                JOIN odontologos o ON c.odontologo_id = o.id
                JOIN servicios s ON c.servicio_id = s.id
                ORDER BY c.fecha DESC, c.hora DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getCounts(): array {
        $counts = [];
        $result = $this->db->query("SELECT estado_cita, COUNT(*) AS total FROM citas GROUP BY estado_cita");
        foreach ($result->fetchAll() as $row) {
            $counts[$row['estado_cita']] = (int) $row['total'];
        }
        return $counts;
    }

    public function create(array $data): bool {
        $sql = "INSERT INTO citas (paciente_id, odontologo_id, servicio_id, fecha, hora, motivo_consulta) VALUES (:paciente_id, :odontologo_id, :servicio_id, :fecha, :hora, :motivo_consulta)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':paciente_id' => (int) ($data['paciente_id'] ?? 0),
            ':odontologo_id' => (int) ($data['odontologo_id'] ?? 0),
            ':servicio_id' => (int) ($data['servicio_id'] ?? 0),
            ':fecha' => trim($data['fecha'] ?? ''),
            ':hora' => trim($data['hora'] ?? ''),
            ':motivo_consulta' => trim($data['motivo_consulta'] ?? ''),
        ]);
    }
}

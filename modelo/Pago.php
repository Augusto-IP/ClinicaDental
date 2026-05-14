<?php
class Pago {
    private $db;

    public function __construct(PDO $pdo) {
        $this->db = $pdo;
    }

    public function getAll(): array {
        $sql = "SELECT p.id, p.fecha_pago, p.monto, p.metodo_pago, p.estado_pago,
                       c.fecha AS cita_fecha, s.nombre AS servicio_nombre,
                       pa.nombre AS paciente_nombre, pa.apellido AS paciente_apellido
                FROM pagos p
                JOIN citas c ON p.cita_id = c.id
                JOIN servicios s ON c.servicio_id = s.id
                JOIN pacientes pa ON c.paciente_id = pa.id
                ORDER BY p.fecha_pago DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getTotals(): array {
        $totals = [];
        $result = $this->db->query("SELECT estado_pago, COUNT(*) AS cantidad, SUM(monto) AS total FROM pagos GROUP BY estado_pago");
        foreach ($result->fetchAll() as $row) {
            $totals[$row['estado_pago']] = [
                'cantidad' => (int) $row['cantidad'],
                'total' => number_format((float) $row['total'], 2),
            ];
        }
        return $totals;
    }

    public function getMethodDistribution(): array {
        $distribution = [];
        $result = $this->db->query("SELECT metodo_pago, COALESCE(SUM(monto),0) AS total FROM pagos WHERE estado_pago = 'pagado' GROUP BY metodo_pago");
        foreach ($result->fetchAll() as $row) {
            $distribution[$row['metodo_pago']] = (float) $row['total'];
        }
        return $distribution;
    }
}

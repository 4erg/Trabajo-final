<?php
require_once BASE_PATH . '/config/Database.php';

class Proyecto
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all(): array
    {
        $sql = 'SELECT p.*, c.nombre AS cliente_nombre
                FROM proyectos p
                INNER JOIN clientes c ON c.id = p.cliente_id
                ORDER BY p.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM proyectos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $proyecto = $stmt->fetch();
        return $proyecto ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO proyectos (cliente_id, nombre, descripcion, fecha_inicio, fecha_fin, estado, presupuesto) VALUES (:cliente_id, :nombre, :descripcion, :fecha_inicio, :fecha_fin, :estado, :presupuesto)');
        return $stmt->execute($this->onlyAllowed($data));
    }

    public function update(int $id, array $data): bool
    {
        $params = $this->onlyAllowed($data);
        $params['id'] = $id;
        $stmt = $this->db->prepare('UPDATE proyectos SET cliente_id = :cliente_id, nombre = :nombre, descripcion = :descripcion, fecha_inicio = :fecha_inicio, fecha_fin = :fecha_fin, estado = :estado, presupuesto = :presupuesto WHERE id = :id');
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM proyectos WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM proyectos')->fetchColumn();
    }

    public function countByEstado(string $estado): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM proyectos WHERE estado = :estado');
        $stmt->execute(['estado' => $estado]);
        return (int) $stmt->fetchColumn();
    }

    public function totalPresupuesto(): float
    {
        return (float) $this->db->query('SELECT COALESCE(SUM(presupuesto), 0) FROM proyectos')->fetchColumn();
    }

    public function byEstado(): array
    {
        $stmt = $this->db->query('SELECT estado, COUNT(*) AS total FROM proyectos GROUP BY estado ORDER BY total DESC');
        return $stmt->fetchAll();
    }

    private function onlyAllowed(array $data): array
    {
        return [
            'cliente_id' => (int) ($data['cliente_id'] ?? 0),
            'nombre' => trim($data['nombre'] ?? ''),
            'descripcion' => trim($data['descripcion'] ?? ''),
            'fecha_inicio' => $data['fecha_inicio'] ?? null,
            'fecha_fin' => $data['fecha_fin'] ?? null,
            'estado' => $data['estado'] ?? 'Pendiente',
            'presupuesto' => (float) ($data['presupuesto'] ?? 0),
        ];
    }
}

<?php
require_once BASE_PATH . '/config/Database.php';

class Cliente
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM clientes ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function active(): array
    {
        $stmt = $this->db->query("SELECT * FROM clientes WHERE estado = 'Activo' ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM clientes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $cliente = $stmt->fetch();
        return $cliente ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO clientes (nombre, ruc, email, telefono, direccion, estado) VALUES (:nombre, :ruc, :email, :telefono, :direccion, :estado)');
        return $stmt->execute($this->onlyAllowed($data));
    }

    public function update(int $id, array $data): bool
    {
        $params = $this->onlyAllowed($data);
        $params['id'] = $id;
        $stmt = $this->db->prepare('UPDATE clientes SET nombre = :nombre, ruc = :ruc, email = :email, telefono = :telefono, direccion = :direccion, estado = :estado WHERE id = :id');
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM clientes WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM clientes')->fetchColumn();
    }

    private function onlyAllowed(array $data): array
    {
        return [
            'nombre' => trim($data['nombre'] ?? ''),
            'ruc' => trim($data['ruc'] ?? ''),
            'email' => trim($data['email'] ?? ''),
            'telefono' => trim($data['telefono'] ?? ''),
            'direccion' => trim($data['direccion'] ?? ''),
            'estado' => $data['estado'] ?? 'Activo',
        ];
    }
}

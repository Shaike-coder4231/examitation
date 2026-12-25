<?php
class Scooter
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(?string $status = null): array
    {
        if ($status !== null && $status !== '') {
            $stmt = $this->db->prepare('SELECT * FROM scooters WHERE status = :status ORDER BY id DESC');
            $stmt->execute([':status' => $status]);
        } else {
            $stmt = $this->db->query('SELECT * FROM scooters ORDER BY id DESC');
        }
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM scooters WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO scooters (model, status, price_per_minute) VALUES (:model, :status, :price)'
        );
        $stmt->execute([
            ':model' => $data['model'],
            ':status' => $data['status'],
            ':price' => $data['price_per_minute'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE scooters SET model = :model, status = :status, price_per_minute = :price WHERE id = :id'
        );
        return $stmt->execute([
            ':model' => $data['model'],
            ':status' => $data['status'],
            ':price' => $data['price_per_minute'],
            ':id'    => $id,
        ]);
    }

    public function setStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE scooters SET status = :status WHERE id = :id');
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }
}
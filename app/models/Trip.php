<?php
class Trip
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        return $this->db->query(
            'SELECT t.*, s.model, s.price_per_minute
             FROM trips t
             JOIN scooters s ON s.id = t.scooter_id
             ORDER BY t.id DESC'
        )->fetchAll();
    }

    public function create(array $data): int
    {
        $scooter = (new Scooter())->getById((int)$data['scooter_id']);
        if (!$scooter || $scooter['status'] !== 'available') {
            throw new Exception('Scooter is not available for a new trip');
        }
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('INSERT INTO trips (scooter_id, start_time) VALUES (:sid, NOW())');
            $stmt->execute([':sid' => (int)$data['scooter_id']]);
            $tripId = (int)$this->db->lastInsertId();
            (new Scooter())->setStatus((int)$data['scooter_id'], 'busy');
            $this->db->commit();
            return $tripId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // БИЗНЕС-ЛОГИКА: расчет стоимости поездки по времени
    public function finish(int $id): array
    {
        $stmt = $this->db->prepare('SELECT * FROM trips WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $trip = $stmt->fetch();
        if (!$trip || $trip['end_time'] !== null) {
            throw new Exception('Trip not found or already finished');
        }
        $seconds = time() - strtotime($trip['start_time']);
        $minutes = max(1, (int)ceil($seconds / 60));
        $scooter = (new Scooter())->getById((int)$trip['scooter_id']);
        $cost = round($minutes * (float)$scooter['price_per_minute'], 2);

        $this->db->beginTransaction();
        try {
            $upd = $this->db->prepare('UPDATE trips SET end_time = NOW(), cost = :cost WHERE id = :id');
            $upd->execute([':cost' => $cost, ':id' => $id]);
            (new Scooter())->setStatus((int)$trip['scooter_id'], 'available');
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
        return ['minutes' => $minutes, 'cost' => $cost];
    }
}
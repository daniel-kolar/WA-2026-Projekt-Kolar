<?php
declare(strict_types=1);

class GuitarModel extends Model
{
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT g.*, u.username AS owner_username
             FROM guitars g
             JOIN users u ON u.id = g.user_id
             WHERE g.id = ?
             LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT g.*, u.username AS owner_username
             FROM guitars g
             JOIN users u ON u.id = g.user_id
             ORDER BY g.created_at DESC, g.id DESC'
        );
        return $stmt->fetchAll();
    }

    public function byUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT g.*, u.username AS owner_username
             FROM guitars g
             JOIN users u ON u.id = g.user_id
             WHERE g.user_id = ?
             ORDER BY g.created_at DESC, g.id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function latest(int $limit): array
    {
        $limit = max(1, $limit);
        $stmt  = $this->db->prepare(
            'SELECT g.*, u.username AS owner_username
             FROM guitars g
             JOIN users u ON u.id = g.user_id
             ORDER BY g.created_at DESC, g.id DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO guitars
                 (user_id, brand, model, type, year, color, description, image_path)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $d['user_id'],
            $d['brand'],
            $d['model'],
            $d['type'],
            $d['year'],
            $d['color'],
            $d['description'],
            $d['image_path'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $stmt = $this->db->prepare(
            'UPDATE guitars
             SET brand       = ?,
                 model       = ?,
                 type        = ?,
                 year        = ?,
                 color       = ?,
                 description = ?,
                 image_path  = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $d['brand'],
            $d['model'],
            $d['type'],
            $d['year'],
            $d['color'],
            $d['description'],
            $d['image_path'],
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM guitars WHERE id = ?');
        $stmt->execute([$id]);
    }
}

<?php
declare(strict_types=1);

class GuitarReviewModel extends Model
{
    // Returns the review along with the parent guitar's owner id so the
    // controller can authorize "review author OR guitar owner OR admin"
    // in a single query.
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*,
                    u.username AS author_username,
                    g.user_id  AS guitar_owner_id
             FROM guitar_reviews r
             JOIN users   u ON u.id = r.user_id
             JOIN guitars g ON g.id = r.guitar_id
             WHERE r.id = ?
             LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function byGuitar(int $guitarId): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, u.username AS author_username
             FROM guitar_reviews r
             JOIN users u ON u.id = r.user_id
             WHERE r.guitar_id = ?
             ORDER BY r.created_at DESC, r.id DESC'
        );
        $stmt->execute([$guitarId]);
        return $stmt->fetchAll();
    }

    public function findByUserAndGuitar(int $userId, int $guitarId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM guitar_reviews WHERE user_id = ? AND guitar_id = ? LIMIT 1'
        );
        $stmt->execute([$userId, $guitarId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO guitar_reviews (user_id, guitar_id, rating, content)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $d['user_id'],
            $d['guitar_id'],
            $d['rating'],
            $d['content'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM guitar_reviews WHERE id = ?');
        $stmt->execute([$id]);
    }
}

<?php
declare(strict_types=1);

class TabModel extends Model
{
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, u.username AS owner_username
             FROM tabs t
             JOIN users u ON u.id = t.user_id
             WHERE t.id = ?
             LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT t.*, u.username AS owner_username
             FROM tabs t
             JOIN users u ON u.id = t.user_id
             ORDER BY t.created_at DESC, t.id DESC'
        );
        return $stmt->fetchAll();
    }

    public function byUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, u.username AS owner_username
             FROM tabs t
             JOIN users u ON u.id = t.user_id
             WHERE t.user_id = ?
             ORDER BY t.created_at DESC, t.id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function latest(int $limit): array
    {
        $limit = max(1, $limit);
        $stmt  = $this->db->prepare(
            'SELECT t.*, u.username AS owner_username
             FROM tabs t
             JOIN users u ON u.id = t.user_id
             ORDER BY t.created_at DESC, t.id DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tabs
                 (user_id, song_title, artist, tuning, capo, difficulty, content)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $d['user_id'],
            $d['song_title'],
            $d['artist'],
            $d['tuning'],
            $d['capo'],
            $d['difficulty'],
            $d['content'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $stmt = $this->db->prepare(
            'UPDATE tabs
             SET song_title = ?,
                 artist     = ?,
                 tuning     = ?,
                 capo       = ?,
                 difficulty = ?,
                 content    = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $d['song_title'],
            $d['artist'],
            $d['tuning'],
            $d['capo'],
            $d['difficulty'],
            $d['content'],
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM tabs WHERE id = ?');
        $stmt->execute([$id]);
    }
}

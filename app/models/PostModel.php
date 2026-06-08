<?php
declare(strict_types=1);

class PostModel extends Model
{
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, u.username AS author_username
             FROM posts p
             JOIN users u ON u.id = p.user_id
             WHERE p.id = ?
             LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // Newest first, with a comment count computed via a correlated subquery.
    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT p.*, u.username AS author_username,
                    (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comment_count
             FROM posts p
             JOIN users u ON u.id = p.user_id
             ORDER BY p.created_at DESC, p.id DESC'
        );
        return $stmt->fetchAll();
    }

    public function latest(int $limit): array
    {
        $limit = max(1, $limit);
        $stmt  = $this->db->prepare(
            'SELECT p.*, u.username AS author_username,
                    (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comment_count
             FROM posts p
             JOIN users u ON u.id = p.user_id
             ORDER BY p.created_at DESC, p.id DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO posts
                 (user_id, title, content, event_date, location)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $d['user_id'],
            $d['title'],
            $d['content'],
            $d['event_date'],
            $d['location'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $stmt = $this->db->prepare(
            'UPDATE posts
             SET title      = ?,
                 content    = ?,
                 event_date = ?,
                 location   = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $d['title'],
            $d['content'],
            $d['event_date'],
            $d['location'],
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM posts WHERE id = ?');
        $stmt->execute([$id]);
    }
}

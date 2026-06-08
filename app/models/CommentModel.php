<?php
declare(strict_types=1);

class CommentModel extends Model
{
    // Returns the comment together with the parent post's author id so
    // that the controller can check the "comment author OR post author"
    // rule in a single query.
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT c.*,
                    u.username AS author_username,
                    p.user_id  AS post_author_id
             FROM comments c
             JOIN users u ON u.id = c.user_id
             JOIN posts p ON p.id = c.post_id
             WHERE c.id = ?
             LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function byPost(int $postId): array
    {
        $stmt = $this->db->prepare(
            'SELECT c.*, u.username AS author_username
             FROM comments c
             JOIN users u ON u.id = c.user_id
             WHERE c.post_id = ?
             ORDER BY c.created_at ASC, c.id ASC'
        );
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO comments (user_id, post_id, content) VALUES (?, ?, ?)'
        );
        $stmt->execute([$d['user_id'], $d['post_id'], $d['content']]);
        return (int)$this->db->lastInsertId();
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM comments WHERE id = ?');
        $stmt->execute([$id]);
    }
}

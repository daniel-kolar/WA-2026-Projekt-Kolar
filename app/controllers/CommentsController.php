<?php
declare(strict_types=1);

class CommentsController extends Controller
{
    public function delete($id = null): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/posts');
        }
        $this->verifyCsrf();

        if (!ctype_digit((string)$id)) {
            $this->notFound();
        }
        $model   = new CommentModel();
        $comment = $model->findById((int)$id);
        if (!$comment) {
            $this->notFound();
        }

        // Per spec: comment author OR post author may delete.
        // Admins may delete any comment as a moderation action.
        $userId          = (int)$_SESSION['user_id'];
        $isCommentAuthor = $userId === (int)$comment['user_id'];
        $isPostAuthor    = $userId === (int)$comment['post_author_id'];
        if (!$isCommentAuthor && !$isPostAuthor && !$this->isAdmin()) {
            $this->forbidden();
        }

        $model->delete((int)$comment['id']);
        $this->flash('success', 'Komentář byl smazán.');
        $this->redirect('/posts/show/' . (int)$comment['post_id']);
    }
}

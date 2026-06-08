<?php
declare(strict_types=1);

class ReviewsController extends Controller
{
    public function delete($id = null): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/guitars');
        }
        $this->verifyCsrf();

        if (!ctype_digit((string)$id)) {
            $this->notFound();
        }
        $model  = new GuitarReviewModel();
        $review = $model->findById((int)$id);
        if (!$review) {
            $this->notFound();
        }

        // Author of the review, owner of the guitar, or admin may delete.
        $userId         = (int)$_SESSION['user_id'];
        $isAuthor       = $userId === (int)$review['user_id'];
        $isGuitarOwner  = $userId === (int)$review['guitar_owner_id'];
        if (!$isAuthor && !$isGuitarOwner && !$this->isAdmin()) {
            $this->forbidden();
        }

        $model->delete((int)$review['id']);
        $this->flash('success', 'Recenze byla smazána.');
        $this->redirect('/guitars/show/' . (int)$review['guitar_id']);
    }
}

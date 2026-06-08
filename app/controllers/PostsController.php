<?php
declare(strict_types=1);

class PostsController extends Controller
{
    public function index(): void
    {
        $model = new PostModel();
        $this->view('posts/index', [
            'title' => 'Blog',
            'posts' => $model->all(),
        ]);
    }

    public function show($id = null): void
    {
        $post     = $this->loadPostOr404($id);
        $comments = (new CommentModel())->byPost((int)$post['id']);
        $this->view('posts/show', [
            'title'    => $post['title'],
            'post'     => $post,
            'comments' => $comments,
        ]);
    }

    public function comment($postId = null): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/posts');
        }
        $this->requireLogin();
        $this->verifyCsrf();

        $post = $this->loadPostOr404($postId);

        $content = trim((string)($_POST['content'] ?? ''));
        if ($content === '') {
            $this->flash('danger', 'Komentář nesmí být prázdný.');
            $this->redirect('/posts/show/' . (int)$post['id']);
        }
        if (mb_strlen($content) > 5000) {
            $this->flash('danger', 'Komentář může mít maximálně 5000 znaků.');
            $this->redirect('/posts/show/' . (int)$post['id']);
        }

        (new CommentModel())->create([
            'user_id' => (int)$_SESSION['user_id'],
            'post_id' => (int)$post['id'],
            'content' => $content,
        ]);
        $this->flash('success', 'Komentář byl přidán.');
        $this->redirect('/posts/show/' . (int)$post['id']);
    }

    public function create(): void
    {
        $this->requireLogin();

        $errors = [];
        $old    = $this->emptyForm();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $old    = $this->collectInput();
            $errors = $this->validate($old);

            if (empty($errors)) {
                $id = (new PostModel())->create([
                    'user_id'    => (int)$_SESSION['user_id'],
                    'title'      => $old['title'],
                    'content'    => $old['content'],
                    'event_date' => $old['event_date'] === '' ? null : $old['event_date'],
                    'location'   => $old['location'] === '' ? null : $old['location'],
                ]);
                $this->flash('success', 'Příspěvek byl publikován.');
                $this->redirect('/posts/show/' . $id);
            }
        }

        $this->view('posts/form', [
            'title'  => 'Nový příspěvek',
            'mode'   => 'create',
            'errors' => $errors,
            'old'    => $old,
            'csrf'   => $this->csrfToken(),
            'postId' => null,
        ]);
    }

    public function edit($id = null): void
    {
        $this->requireLogin();
        $post = $this->loadPostOr404($id);
        $this->ensureOwner($post);

        $errors = [];
        $old    = [
            'title'      => $post['title'],
            'content'    => $post['content'],
            'event_date' => $post['event_date'] ?? '',
            'location'   => $post['location'] ?? '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $old    = $this->collectInput();
            $errors = $this->validate($old);

            if (empty($errors)) {
                (new PostModel())->update((int)$post['id'], [
                    'title'      => $old['title'],
                    'content'    => $old['content'],
                    'event_date' => $old['event_date'] === '' ? null : $old['event_date'],
                    'location'   => $old['location'] === '' ? null : $old['location'],
                ]);
                $this->flash('success', 'Příspěvek byl upraven.');
                $this->redirect('/posts/show/' . (int)$post['id']);
            }
        }

        $this->view('posts/form', [
            'title'  => 'Upravit příspěvek',
            'mode'   => 'edit',
            'errors' => $errors,
            'old'    => $old,
            'csrf'   => $this->csrfToken(),
            'postId' => (int)$post['id'],
        ]);
    }

    public function delete($id = null): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/posts');
        }
        $this->verifyCsrf();

        $post = $this->loadPostOr404($id);
        $this->ensureOwner($post);

        // Comments cascade-delete via FK ON DELETE CASCADE.
        (new PostModel())->delete((int)$post['id']);
        $this->flash('success', 'Příspěvek byl smazán.');
        $this->redirect('/posts');
    }

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------

    private function loadPostOr404($id): array
    {
        if (!ctype_digit((string)$id)) {
            $this->notFound();
        }
        $post = (new PostModel())->findById((int)$id);
        if (!$post) {
            $this->notFound();
        }
        return $post;
    }

    private function ensureOwner(array $post): void
    {
        if ($this->isAdmin()) {
            return;
        }
        if ((int)$post['user_id'] !== (int)($_SESSION['user_id'] ?? 0)) {
            $this->forbidden();
        }
    }

    private function emptyForm(): array
    {
        return [
            'title'      => '',
            'content'    => '',
            'event_date' => '',
            'location'   => '',
        ];
    }

    private function collectInput(): array
    {
        return [
            'title'      => trim((string)($_POST['title'] ?? '')),
            'content'    => (string)($_POST['content'] ?? ''),
            'event_date' => trim((string)($_POST['event_date'] ?? '')),
            'location'   => trim((string)($_POST['location'] ?? '')),
        ];
    }

    private function validate(array $d): array
    {
        $errors = [];
        if ($d['title'] === '' || mb_strlen($d['title']) > 200) {
            $errors[] = 'Titulek je povinný (1–200 znaků).';
        }
        if (trim($d['content']) === '') {
            $errors[] = 'Obsah příspěvku nesmí být prázdný.';
        }
        if ($d['event_date'] !== '') {
            // Accept HTML5 date input (YYYY-MM-DD) only.
            $dt = DateTime::createFromFormat('Y-m-d', $d['event_date']);
            if (!$dt || $dt->format('Y-m-d') !== $d['event_date']) {
                $errors[] = 'Datum události musí být ve formátu YYYY-MM-DD.';
            }
        }
        if (mb_strlen($d['location']) > 150) {
            $errors[] = 'Místo může mít maximálně 150 znaků.';
        }
        return $errors;
    }
}

<?php
declare(strict_types=1);

class TabsController extends Controller
{
    private const DIFFICULTIES = ['beginner', 'intermediate', 'advanced'];

    public function index(): void
    {
        $model = new TabModel();
        $this->view('tabs/index', [
            'title'   => 'Tabulatury',
            'heading' => 'Všechny taby',
            'tabs'    => $model->all(),
        ]);
    }

    public function mine(): void
    {
        $this->requireLogin();
        $model = new TabModel();
        $this->view('tabs/index', [
            'title'   => 'Moje taby',
            'heading' => 'Moje taby',
            'tabs'    => $model->byUser((int)$_SESSION['user_id']),
        ]);
    }

    public function show($id = null): void
    {
        $tab = $this->loadTabOr404($id);
        $this->view('tabs/show', [
            'title' => $tab['song_title'] . ' — ' . $tab['artist'],
            'tab'   => $tab,
        ]);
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
                $id = (new TabModel())->create([
                    'user_id'    => (int)$_SESSION['user_id'],
                    'song_title' => $old['song_title'],
                    'artist'     => $old['artist'],
                    'tuning'     => $old['tuning'] === '' ? 'Standard E' : $old['tuning'],
                    'capo'       => (int)$old['capo'],
                    'difficulty' => $old['difficulty'],
                    'content'    => $old['content'],
                ]);
                $this->flash('success', 'Tab byl přidán.');
                $this->redirect('/tabs/show/' . $id);
            }
        }

        $this->view('tabs/form', [
            'title'         => 'Přidat tab',
            'mode'          => 'create',
            'errors'        => $errors,
            'old'           => $old,
            'csrf'          => $this->csrfToken(),
            'difficulties'  => self::DIFFICULTIES,
            'tabId'         => null,
        ]);
    }

    public function edit($id = null): void
    {
        $this->requireLogin();
        $tab = $this->loadTabOr404($id);
        $this->ensureOwner($tab);

        $errors = [];
        $old    = [
            'song_title' => $tab['song_title'],
            'artist'     => $tab['artist'],
            'tuning'     => $tab['tuning'],
            'capo'       => (string)$tab['capo'],
            'difficulty' => $tab['difficulty'],
            'content'    => $tab['content'],
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $old    = $this->collectInput();
            $errors = $this->validate($old);

            if (empty($errors)) {
                (new TabModel())->update((int)$tab['id'], [
                    'song_title' => $old['song_title'],
                    'artist'     => $old['artist'],
                    'tuning'     => $old['tuning'] === '' ? 'Standard E' : $old['tuning'],
                    'capo'       => (int)$old['capo'],
                    'difficulty' => $old['difficulty'],
                    'content'    => $old['content'],
                ]);
                $this->flash('success', 'Tab byl upraven.');
                $this->redirect('/tabs/show/' . (int)$tab['id']);
            }
        }

        $this->view('tabs/form', [
            'title'        => 'Upravit tab',
            'mode'         => 'edit',
            'errors'       => $errors,
            'old'          => $old,
            'csrf'         => $this->csrfToken(),
            'difficulties' => self::DIFFICULTIES,
            'tabId'        => (int)$tab['id'],
        ]);
    }

    public function delete($id = null): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/tabs');
        }
        $this->verifyCsrf();

        $tab = $this->loadTabOr404($id);
        $this->ensureOwner($tab);

        (new TabModel())->delete((int)$tab['id']);
        $this->flash('success', 'Tab byl smazán.');
        $this->redirect('/tabs/mine');
    }

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------

    private function loadTabOr404($id): array
    {
        if (!ctype_digit((string)$id)) {
            $this->notFound();
        }
        $tab = (new TabModel())->findById((int)$id);
        if (!$tab) {
            $this->notFound();
        }
        return $tab;
    }

    private function ensureOwner(array $tab): void
    {
        if ($this->isAdmin()) {
            return;
        }
        if ((int)$tab['user_id'] !== (int)($_SESSION['user_id'] ?? 0)) {
            $this->forbidden();
        }
    }

    private function emptyForm(): array
    {
        return [
            'song_title' => '',
            'artist'     => '',
            'tuning'     => 'Standard E',
            'capo'       => '0',
            'difficulty' => 'beginner',
            'content'    => '',
        ];
    }

    private function collectInput(): array
    {
        return [
            'song_title' => trim((string)($_POST['song_title'] ?? '')),
            'artist'     => trim((string)($_POST['artist'] ?? '')),
            'tuning'     => trim((string)($_POST['tuning'] ?? '')),
            'capo'       => trim((string)($_POST['capo'] ?? '0')),
            'difficulty' => (string)($_POST['difficulty'] ?? ''),
            'content'    => (string)($_POST['content'] ?? ''),
        ];
    }

    private function validate(array $d): array
    {
        $errors = [];
        if ($d['song_title'] === '' || mb_strlen($d['song_title']) > 150) {
            $errors[] = 'Název skladby je povinný (1–150 znaků).';
        }
        if ($d['artist'] === '' || mb_strlen($d['artist']) > 150) {
            $errors[] = 'Interpret je povinný (1–150 znaků).';
        }
        if (mb_strlen($d['tuning']) > 50) {
            $errors[] = 'Ladění může mít maximálně 50 znaků.';
        }
        if (!ctype_digit($d['capo']) || (int)$d['capo'] < 0 || (int)$d['capo'] > 24) {
            $errors[] = 'Kapodastr musí být celé číslo 0–24.';
        }
        if (!in_array($d['difficulty'], self::DIFFICULTIES, true)) {
            $errors[] = 'Neplatná obtížnost.';
        }
        if ($d['content'] === '') {
            $errors[] = 'Obsah tabu nesmí být prázdný.';
        }
        return $errors;
    }
}

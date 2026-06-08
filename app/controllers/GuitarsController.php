<?php
declare(strict_types=1);

class GuitarsController extends Controller
{
    private const TYPES = ['acoustic', 'electric', 'classical', 'bass'];

    public function index(): void
    {
        $model = new GuitarModel();
        $this->view('guitars/index', [
            'title'   => 'Kytary',
            'heading' => 'Všechny kytary',
            'guitars' => $model->all(),
        ]);
    }

    public function mine(): void
    {
        $this->requireLogin();
        $model = new GuitarModel();
        $this->view('guitars/index', [
            'title'   => 'Moje kytary',
            'heading' => 'Moje kytary',
            'guitars' => $model->byUser((int)$_SESSION['user_id']),
        ]);
    }

    public function show($id = null): void
    {
        $guitar      = $this->loadGuitarOr404($id);
        $reviewModel = new GuitarReviewModel();
        $reviews     = $reviewModel->byGuitar((int)$guitar['id']);

        // Locate the current user's own review (if any) and decide
        // whether they're eligible to add a new one.
        $userId     = (int)($_SESSION['user_id'] ?? 0);
        $userReview = null;
        foreach ($reviews as $r) {
            if ((int)$r['user_id'] === $userId) {
                $userReview = $r;
                break;
            }
        }
        // Anyone logged in (including the owner) can review, as long as they
        // haven't already reviewed this guitar.
        $canReview = $userId > 0 && $userReview === null;

        $this->view('guitars/show', [
            'title'      => $guitar['brand'] . ' ' . $guitar['model'],
            'guitar'     => $guitar,
            'reviews'    => $reviews,
            'userReview' => $userReview,
            'canReview'  => $canReview,
            'csrf'       => $this->csrfToken(),
        ]);
    }

    public function review($guitarId = null): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/guitars');
        }
        $this->requireLogin();
        $this->verifyCsrf();

        $guitar = $this->loadGuitarOr404($guitarId);
        $userId = (int)$_SESSION['user_id'];
        $back   = '/guitars/show/' . (int)$guitar['id'];

        $reviewModel = new GuitarReviewModel();
        if ($reviewModel->findByUserAndGuitar($userId, (int)$guitar['id'])) {
            $this->flash('warning', 'Tuto kytaru jste už recenzovali. Pro novou recenzi nejdřív smažte tu starou.');
            $this->redirect($back);
        }

        $rating  = (int)($_POST['rating'] ?? 0);
        $content = trim((string)($_POST['content'] ?? ''));

        if ($rating < 1 || $rating > 10) {
            $this->flash('danger', 'Hodnocení musí být v rozsahu 1–10.');
            $this->redirect($back);
        }
        if ($content === '') {
            $this->flash('danger', 'Text recenze nesmí být prázdný.');
            $this->redirect($back);
        }
        if (mb_strlen($content) > 1000) {
            $this->flash('danger', 'Recenze může mít maximálně 1000 znaků.');
            $this->redirect($back);
        }

        $reviewModel->create([
            'user_id'   => $userId,
            'guitar_id' => (int)$guitar['id'],
            'rating'    => $rating,
            'content'   => $content,
        ]);
        $this->flash('success', 'Recenze byla přidána.');
        $this->redirect($back);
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

            $imageName = null;
            if (empty($errors)) {
                $up = $this->handleUpload($_FILES['image'] ?? null);
                if ($up['error'] !== null) {
                    $errors[] = $up['error'];
                } else {
                    $imageName = $up['filename'];
                }
            }

            if (empty($errors)) {
                $model = new GuitarModel();
                $id    = $model->create([
                    'user_id'     => (int)$_SESSION['user_id'],
                    'brand'       => $old['brand'],
                    'model'       => $old['model'],
                    'type'        => $old['type'],
                    'year'        => $old['year'] === '' ? null : (int)$old['year'],
                    'color'       => $old['color'],
                    'description' => $old['description'] === '' ? null : $old['description'],
                    'image_path'  => $imageName,
                ]);
                $this->flash('success', 'Kytara byla přidána.');
                $this->redirect('/guitars/show/' . $id);
            }
        }

        $this->view('guitars/form', [
            'title'        => 'Přidat kytaru',
            'mode'         => 'create',
            'errors'       => $errors,
            'old'          => $old,
            'csrf'         => $this->csrfToken(),
            'types'        => self::TYPES,
            'currentImage' => null,
            'guitarId'     => null,
        ]);
    }

    public function edit($id = null): void
    {
        $this->requireLogin();
        $guitar = $this->loadGuitarOr404($id);
        $this->ensureOwner($guitar);

        $errors = [];
        $old    = [
            'brand'       => $guitar['brand'],
            'model'       => $guitar['model'],
            'type'        => $guitar['type'],
            'year'        => $guitar['year'] === null ? '' : (string)$guitar['year'],
            'color'       => $guitar['color'],
            'description' => $guitar['description'] ?? '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $old    = $this->collectInput();
            $errors = $this->validate($old);

            $newImageName = null;
            if (empty($errors)) {
                $up = $this->handleUpload($_FILES['image'] ?? null);
                if ($up['error'] !== null) {
                    $errors[] = $up['error'];
                } else {
                    $newImageName = $up['filename']; // may be null if no upload
                }
            }

            if (empty($errors)) {
                $imageName = $newImageName ?? $guitar['image_path'];

                (new GuitarModel())->update((int)$guitar['id'], [
                    'brand'       => $old['brand'],
                    'model'       => $old['model'],
                    'type'        => $old['type'],
                    'year'        => $old['year'] === '' ? null : (int)$old['year'],
                    'color'       => $old['color'],
                    'description' => $old['description'] === '' ? null : $old['description'],
                    'image_path'  => $imageName,
                ]);

                if ($newImageName !== null && !empty($guitar['image_path'])) {
                    $this->deleteImageFile($guitar['image_path']);
                }
                $this->flash('success', 'Kytara byla upravena.');
                $this->redirect('/guitars/show/' . (int)$guitar['id']);
            }

            // Validation failed but we already moved the upload — roll it back.
            if ($newImageName !== null) {
                $this->deleteImageFile($newImageName);
            }
        }

        $this->view('guitars/form', [
            'title'        => 'Upravit kytaru',
            'mode'         => 'edit',
            'errors'       => $errors,
            'old'          => $old,
            'csrf'         => $this->csrfToken(),
            'types'        => self::TYPES,
            'currentImage' => $guitar['image_path'] ?? null,
            'guitarId'     => (int)$guitar['id'],
        ]);
    }

    public function delete($id = null): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/guitars');
        }
        $this->verifyCsrf();

        $guitar = $this->loadGuitarOr404($id);
        $this->ensureOwner($guitar);

        (new GuitarModel())->delete((int)$guitar['id']);
        if (!empty($guitar['image_path'])) {
            $this->deleteImageFile($guitar['image_path']);
        }

        $this->flash('success', 'Kytara byla smazána.');
        $this->redirect('/guitars/mine');
    }

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------

    private function loadGuitarOr404($id): array
    {
        if (!ctype_digit((string)$id)) {
            $this->notFound();
        }
        $guitar = (new GuitarModel())->findById((int)$id);
        if (!$guitar) {
            $this->notFound();
        }
        return $guitar;
    }

    private function ensureOwner(array $guitar): void
    {
        // Admins can manage any record; owners can manage their own.
        if ($this->isAdmin()) {
            return;
        }
        if ((int)$guitar['user_id'] !== (int)($_SESSION['user_id'] ?? 0)) {
            $this->forbidden();
        }
    }

    private function emptyForm(): array
    {
        return [
            'brand'       => '',
            'model'       => '',
            'type'        => 'electric',
            'year'        => '',
            'color'       => '',
            'description' => '',
        ];
    }

    private function collectInput(): array
    {
        return [
            'brand'       => trim((string)($_POST['brand'] ?? '')),
            'model'       => trim((string)($_POST['model'] ?? '')),
            'type'        => (string)($_POST['type'] ?? ''),
            'year'        => trim((string)($_POST['year'] ?? '')),
            'color'       => trim((string)($_POST['color'] ?? '')),
            'description' => trim((string)($_POST['description'] ?? '')),
        ];
    }

    private function validate(array $d): array
    {
        $errors = [];
        if ($d['brand'] === '' || mb_strlen($d['brand']) > 100) {
            $errors[] = 'Značka je povinná (1–100 znaků).';
        }
        if ($d['model'] === '' || mb_strlen($d['model']) > 100) {
            $errors[] = 'Model je povinný (1–100 znaků).';
        }
        if (!in_array($d['type'], self::TYPES, true)) {
            $errors[] = 'Neplatný typ kytary.';
        }
        if ($d['year'] !== '') {
            $maxYear = (int)date('Y') + 1;
            if (!ctype_digit($d['year']) || (int)$d['year'] < 1900 || (int)$d['year'] > $maxYear) {
                $errors[] = "Rok musí být celé číslo v rozsahu 1900–{$maxYear}.";
            }
        }
        if (mb_strlen($d['color']) > 50) {
            $errors[] = 'Barva může mít maximálně 50 znaků.';
        }
        return $errors;
    }

    // Validates the uploaded file and moves it to public/uploads/guitars.
    // Returns ['error' => string|null, 'filename' => string|null].
    private function handleUpload(?array $file): array
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['error' => null, 'filename' => null];
        }

        $cfg          = require __DIR__ . '/../config/config.php';
        $allowedMimes = $cfg['uploads']['allowed_mimes'];
        $maxBytes     = (int)$cfg['uploads']['max_bytes'];
        $dir          = $cfg['uploads']['guitars_dir'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            // INI_SIZE / FORM_SIZE / PARTIAL / etc.
            return ['error' => 'Nahrávání obrázku selhalo (kód ' . (int)$file['error'] . ').', 'filename' => null];
        }
        if ((int)$file['size'] > $maxBytes) {
            $mb = (int)($maxBytes / 1024 / 1024);
            return ['error' => "Obrázek je příliš velký (max {$mb} MB).", 'filename' => null];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']) ?: '';
        if (!in_array($mime, $allowedMimes, true)) {
            return ['error' => 'Povolené formáty jsou pouze JPEG, PNG a WEBP.', 'filename' => null];
        }

        $extMap   = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $ext      = $extMap[$mime];
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            return ['error' => 'Cílová složka pro obrázky neexistuje.', 'filename' => null];
        }
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $filename)) {
            return ['error' => 'Soubor se nepodařilo uložit na server.', 'filename' => null];
        }
        return ['error' => null, 'filename' => $filename];
    }

    private function deleteImageFile(string $filename): void
    {
        $cfg  = require __DIR__ . '/../config/config.php';
        // basename() guards against directory traversal if the DB value is ever malformed.
        $path = $cfg['uploads']['guitars_dir'] . '/' . basename($filename);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}

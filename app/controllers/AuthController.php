<?php
declare(strict_types=1);

class AuthController extends Controller
{
    public function register(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }

        $errors = [];
        $old    = ['username' => '', 'email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();

            $username        = trim((string)($_POST['username'] ?? ''));
            $email           = trim((string)($_POST['email'] ?? ''));
            $password        = (string)($_POST['password'] ?? '');
            $passwordConfirm = (string)($_POST['password_confirm'] ?? '');

            $old = ['username' => $username, 'email' => $email];

            if ($username === '' || mb_strlen($username) > 50) {
                $errors[] = 'Uživatelské jméno musí mít 1–50 znaků.';
            } elseif (!preg_match('/^[A-Za-z0-9_]+$/', $username)) {
                $errors[] = 'Uživatelské jméno smí obsahovat pouze písmena, číslice a podtržítko.';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
                $errors[] = 'E-mail nemá platný formát.';
            }

            if (strlen($password) < 8) {
                $errors[] = 'Heslo musí mít alespoň 8 znaků.';
            }

            if ($password !== $passwordConfirm) {
                $errors[] = 'Hesla se neshodují.';
            }

            $userModel = new UserModel();

            if (empty($errors)) {
                if ($userModel->findByUsername($username)) {
                    $errors[] = 'Toto uživatelské jméno už je obsazené.';
                }
                if ($userModel->findByEmail($email)) {
                    $errors[] = 'Tento e-mail už je registrovaný.';
                }
            }

            if (empty($errors)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $id   = $userModel->create($username, $email, $hash);

                // Log the new user in immediately. New accounts are always
                // 'user' role — promotion to admin happens only in the DB.
                session_regenerate_id(true);
                $_SESSION['user_id']  = $id;
                $_SESSION['username'] = $username;
                $_SESSION['role']     = 'user';

                $this->flash('success', 'Registrace proběhla úspěšně. Jste přihlášen/a.');
                $this->redirect('/');
            }
        }

        $this->view('auth/register', [
            'title'  => 'Registrace',
            'errors' => $errors,
            'old'    => $old,
            'csrf'   => $this->csrfToken(),
        ]);
    }

    public function login(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }

        $errors = [];
        $old    = ['username' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();

            $username = trim((string)($_POST['username'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $old      = ['username' => $username];

            if ($username === '' || $password === '') {
                $errors[] = 'Vyplňte uživatelské jméno i heslo.';
            } else {
                $userModel = new UserModel();
                $user      = $userModel->findByUsername($username);

                if (!$user || !password_verify($password, $user['password_hash'])) {
                    // Same message for both branches to avoid user enumeration.
                    $errors[] = 'Neplatné přihlašovací údaje.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user_id']  = (int)$user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role']     = $user['role'] ?? 'user';

                    $this->flash('success', 'Přihlášení proběhlo úspěšně.');
                    $this->redirect('/');
                }
            }
        }

        $this->view('auth/login', [
            'title'  => 'Přihlášení',
            'errors' => $errors,
            'old'    => $old,
            'csrf'   => $this->csrfToken(),
        ]);
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
        }
        $this->verifyCsrf();

        // Destroy the session per spec, then start a clean one to carry the flash.
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();

        session_start();
        session_regenerate_id(true);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $this->flash('success', 'Byl/a jste odhlášen/a.');
        $this->redirect('/');
    }
}

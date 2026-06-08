<?php
declare(strict_types=1);

class Controller
{
    // Render a view inside the shared header/footer layout.
    protected function view(string $name, array $data = []): void
    {
        $viewFile = __DIR__ . '/../views/' . $name . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException("View not found: {$name}");
        }
        extract($data, EXTR_SKIP);
        $flashes = $this->getFlashes();

        require __DIR__ . '/../views/layouts/header.php';
        require $viewFile;
        require __DIR__ . '/../views/layouts/footer.php';
    }

    // Redirect to an app-relative path (e.g. "/auth/login").
    protected function redirect(string $path): void
    {
        $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        $base = rtrim($base, '/');
        header('Location: ' . $base . '/' . ltrim($path, '/'));
        exit;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    protected function getFlashes(): array
    {
        $flashes = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flashes;
    }

    protected function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    protected function isAdmin(): bool
    {
        return ($_SESSION['role'] ?? null) === 'admin';
    }

    protected function requireLogin(): void
    {
        if (!$this->isLoggedIn()) {
            $this->flash('warning', 'Pro tuto akci se musíte přihlásit.');
            $this->redirect('/auth/login');
        }
    }

    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(419);
            exit('Neplatný CSRF token.');
        }
    }

    protected function forbidden(string $message = 'Přístup zamítnut.'): void
    {
        http_response_code(403);
        echo '<h1>403 — ' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</h1>';
        exit;
    }

    protected function notFound(string $message = 'Stránka nenalezena.'): void
    {
        http_response_code(404);
        echo '<h1>404 — ' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</h1>';
        exit;
    }
}

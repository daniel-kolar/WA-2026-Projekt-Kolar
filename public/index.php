<?php
declare(strict_types=1);

// Secure session cookie before session_start.
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
session_start();

$config = require __DIR__ . '/../app/config/config.php';

if (!empty($config['app']['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    ini_set('display_errors', '0');
}

require __DIR__ . '/../app/core/Database.php';
require __DIR__ . '/../app/core/Router.php';
require __DIR__ . '/../app/core/Controller.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/core/App.php';

// Autoload controllers and models on demand.
spl_autoload_register(function (string $class): void {
    $candidates = [
        __DIR__ . '/../app/controllers/' . $class . '.php',
        __DIR__ . '/../app/models/'      . $class . '.php',
    ];
    foreach ($candidates as $file) {
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

// Ensure a CSRF token exists for every request so layouts can read it.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

(new App())->run();

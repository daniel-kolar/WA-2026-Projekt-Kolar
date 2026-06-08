<?php
// Shared layout header.
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$navCsrf = $_SESSION['csrf_token'] ?? '';

// Determine which top-level section is active so we can highlight it.
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
$relative = $base !== '' && str_starts_with($path, $base) ? substr($path, strlen($base)) : $path;
$firstSegment = explode('/', trim($relative, '/'))[0] ?? '';
$activeSection = in_array($firstSegment, ['guitars', 'tabs', 'posts', 'metronome'], true) ? $firstSegment : '';
?>
<!DOCTYPE html>
<html lang="cs" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'TabStock', ENT_QUOTES, 'UTF-8') ?></title>
    <script>
        // Apply saved theme BEFORE any CSS loads to avoid flash of wrong theme.
        // Default is dark; user choice (light/dark) lives in localStorage.
        (function () {
            try {
                var saved = localStorage.getItem('tabstock-theme');
                var theme = saved === 'light' || saved === 'dark' ? saved : 'dark';
                document.documentElement.setAttribute('data-bs-theme', theme);
            } catch (e) { /* localStorage blocked — keep default */ }
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/css/style.css">
    <script src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/js/app.js" defer></script>
</head>
<body class="bg-body-tertiary">

<nav class="navbar navbar-expand-lg bg-body border-bottom shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold"
           href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/">
            <?php $size = 32; $class = 'brand-mark'; include __DIR__ . '/../partials/logo-mark.php'; ?>
            <span>TabStock</span>
        </a>
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Přepnout navigaci">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $activeSection === 'guitars' ? 'active' : '' ?>"
                       href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars">Kytary</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeSection === 'tabs' ? 'active' : '' ?>"
                       href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/tabs">Tabs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeSection === 'posts' ? 'active' : '' ?>"
                       href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/posts">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeSection === 'metronome' ? 'active' : '' ?>"
                       href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/metronome">Metronom</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <button type="button" class="btn theme-toggle nav-link px-2"
                            data-theme-toggle aria-label="Přepnout tmavý / světlý režim"
                            title="Přepnout tmavý / světlý režim">
                        <svg class="theme-icon theme-icon-sun" width="20" height="20" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="4"/>
                            <path d="M12 2v2"/><path d="M12 20v2"/>
                            <path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/>
                            <path d="M2 12h2"/><path d="M20 12h2"/>
                            <path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                        </svg>
                        <svg class="theme-icon theme-icon-moon" width="20" height="20" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                        </svg>
                    </button>
                </li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <?= htmlspecialchars($_SESSION['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            <?php if (($_SESSION['role'] ?? null) === 'admin'): ?>
                                <span class="badge bg-warning text-dark ms-1">admin</span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars/mine">Moje kytary</a></li>
                            <li><a class="dropdown-item" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/tabs/mine">Moje taby</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="post" action="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/auth/logout" class="px-3 py-1">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($navCsrf, ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Odhlásit</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/auth/login">Přihlásit se</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-primary btn-sm" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/auth/register">Registrace</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
<?php if (!empty($flashes)): ?>
    <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= htmlspecialchars($f['type'], ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($f['message'], ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zavřít"></button>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

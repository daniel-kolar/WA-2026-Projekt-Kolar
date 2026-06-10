<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$difficultyLabels = [
    'beginner'     => 'Začátečník',
    'intermediate' => 'Středně pokročilý',
    'advanced'     => 'Pokročilý',
];
$tab = $tab ?? [];
$isOwner   = isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] === (int)$tab['user_id'];
$isAdmin   = ($_SESSION['role'] ?? null) === 'admin';
$canManage = $isOwner || $isAdmin;
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/tabs">Tabs</a></li>
        <li class="breadcrumb-item active" aria-current="page">
            <?= htmlspecialchars($tab['song_title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
        </li>
    </ol>
</nav>

<h1 class="h3 mb-0"><?= htmlspecialchars($tab['song_title'] ?? '', ENT_QUOTES, 'UTF-8') ?></h1>
<p class="text-muted"><?= htmlspecialchars($tab['artist'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>

<div class="d-flex flex-wrap gap-3 small text-muted mb-3">
    <span><strong>Ladění:</strong> <?= htmlspecialchars($tab['tuning'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
    <span><strong>Kapodastr:</strong>
        <?= (int)$tab['capo'] === 0 ? 'bez kapodastru' : ((int)$tab['capo'] . '. lad.') ?>
    </span>
    <span><strong>Obtížnost:</strong>
        <?= htmlspecialchars($difficultyLabels[$tab['difficulty']] ?? $tab['difficulty'], ENT_QUOTES, 'UTF-8') ?>
    </span>
    <span><strong>Autor zápisu:</strong> <?= htmlspecialchars($tab['owner_username'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
</div>

<div class="mb-2">
    <button type="button" class="btn btn-sm btn-outline-secondary" data-copy-target="#tab-content">
        Zkopírovat tab
    </button>
</div>

<pre id="tab-content" class="tab-content"><?= htmlspecialchars($tab['content'] ?? '', ENT_QUOTES, 'UTF-8') ?></pre>

<?php if ($canManage): ?>
    <div class="d-flex gap-2 mt-3 align-items-center">
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/tabs/edit/<?= (int)$tab['id'] ?>"
           class="btn btn-outline-primary btn-sm">Upravit</a>
        <form method="post"
              action="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/tabs/delete/<?= (int)$tab['id'] ?>"
              onsubmit="return confirm('Opravdu smazat tento tab?');">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="btn btn-outline-danger btn-sm">Smazat</button>
        </form>
        <?php if (!$isOwner && $isAdmin): ?>
            <span class="badge bg-warning text-dark">admin akce</span>
        <?php endif; ?>
    </div>
<?php endif; ?>

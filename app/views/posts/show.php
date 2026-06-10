<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if (!isset($post)) {
    $post = [];
}
if (!isset($comments) || !is_array($comments)) {
    $comments = [];
}
$isOwner   = isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] === (int)($post['user_id'] ?? 0);
$isAdmin   = ($_SESSION['role'] ?? null) === 'admin';
$canManage = $isOwner || $isAdmin;
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/posts">Blog</a></li>
        <li class="breadcrumb-item active" aria-current="page">
            <?= htmlspecialchars($post['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
        </li>
    </ol>
</nav>

<article>
    <h1 class="h3 mb-2"><?= htmlspecialchars($post['title'] ?? '', ENT_QUOTES, 'UTF-8') ?></h1>

    <p class="text-muted small mb-2">
        Autor: <?= htmlspecialchars($post['author_username'] ?? '' , ENT_QUOTES, 'UTF-8') ?>
        · Publikováno: <?= htmlspecialchars(date('j. n. Y H:i', strtotime($post['created_at'])), ENT_QUOTES, 'UTF-8') ?>
    </p>

    <?php if (!empty($post['event_date']) || !empty($post['location'])): ?>
        <p class="small text-muted">
            <?php if (!empty($post['event_date'])): ?>
                <strong>Událost:</strong>
                <?= htmlspecialchars(date('j. n. Y', strtotime($post['event_date'])), ENT_QUOTES, 'UTF-8') ?>
            <?php endif; ?>
            <?php if (!empty($post['location'])): ?>
                <?php if (!empty($post['event_date'])): ?>·<?php endif; ?>
                <?= htmlspecialchars($post['location'], ENT_QUOTES, 'UTF-8') ?>
            <?php endif; ?>
        </p>
    <?php endif; ?>

    <div class="post-body my-4">
        <?= nl2br(htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8')) ?>
    </div>

    <?php if ($canManage): ?>
        <div class="d-flex gap-2 mb-4 align-items-center">
            <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/posts/edit/<?= (int)$post['id'] ?>"
               class="btn btn-outline-primary btn-sm">Upravit</a>
            <form method="post"
                  action="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/posts/delete/<?= (int)$post['id'] ?>"
                  onsubmit="return confirm('Opravdu smazat tento příspěvek? Smažou se i všechny komentáře.');">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="btn btn-outline-danger btn-sm">Smazat</button>
            </form>
            <?php if (!$isOwner && $isAdmin): ?>
                <span class="badge bg-warning text-dark">admin akce</span>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</article>

<hr class="my-4">

<section>
    <h2 class="h5 mb-3">Komentáře (<?= count($comments) ?>)</h2>

    <?php if (empty($comments)): ?>
        <p class="text-muted"><em>Zatím žádné komentáře.</em></p>
    <?php else: ?>
        <div class="d-flex flex-column gap-2 mb-4">
            <?php foreach ($comments as $c):
                $canDelete = isset($_SESSION['user_id']) && (
                    (int)$_SESSION['user_id'] === (int)$c['user_id'] ||
                    (int)$_SESSION['user_id'] === (int)$post['user_id'] ||
                    $isAdmin
                );
            ?>
                <div class="card comment-card">
                    <div class="card-body py-2 px-3">
                        <p class="small text-muted mb-1">
                            <strong><?= htmlspecialchars($c['author_username'], ENT_QUOTES, 'UTF-8') ?></strong>
                            · <?= htmlspecialchars(date('j. n. Y H:i', strtotime($c['created_at'])), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <p class="mb-1"><?= nl2br(htmlspecialchars($c['content'], ENT_QUOTES, 'UTF-8')) ?></p>
                        <?php if ($canDelete): ?>
                            <form method="post"
                                  action="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/comments/delete/<?= (int)$c['id'] ?>"
                                  class="d-inline"
                                  onsubmit="return confirm('Smazat tento komentář?');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="btn btn-link btn-sm text-danger p-0">Smazat komentář</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
        <h3 class="h6">Přidat komentář</h3>
        <form method="post"
              action="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/posts/comment/<?= (int)$post['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <div class="mb-3">
                <textarea class="form-control" name="content" rows="3" required maxlength="5000"
                          placeholder="Napište komentář…"></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Odeslat komentář</button>
        </form>
    <?php else: ?>
        <p class="text-muted">
            <em>Pro přidání komentáře se
                <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/auth/login">přihlaste</a>.</em>
        </p>
    <?php endif; ?>
</section>

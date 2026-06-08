<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
?>

<div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
    <h1 class="h3 mb-0">Blog</h1>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/posts/create" class="btn btn-primary">Nový příspěvek</a>
    <?php endif; ?>
</div>

<?php if (empty($posts)): ?>
    <p class="text-muted"><em>Zatím žádné příspěvky.</em></p>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <?php foreach ($posts as $p): ?>
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h6 card-title">
                            <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/posts/show/<?= (int)$p['id'] ?>"
                               class="text-decoration-none">
                                <?= htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </h2>
                        <p class="text-muted small mb-2">
                            <?= htmlspecialchars($p['author_username'], ENT_QUOTES, 'UTF-8') ?>
                            · <?= htmlspecialchars(date('j. n. Y', strtotime($p['created_at'])), ENT_QUOTES, 'UTF-8') ?>
                            · <?= (int)$p['comment_count'] ?> komentářů
                        </p>
                        <?php if (!empty($p['event_date']) || !empty($p['location'])): ?>
                            <p class="small text-muted mb-2">
                                <?php if (!empty($p['event_date'])): ?>
                                    <strong>Událost:</strong>
                                    <?= htmlspecialchars(date('j. n. Y', strtotime($p['event_date'])), ENT_QUOTES, 'UTF-8') ?>
                                <?php endif; ?>
                                <?php if (!empty($p['location'])): ?>
                                    <?php if (!empty($p['event_date'])): ?>·<?php endif; ?>
                                    <?= htmlspecialchars($p['location'], ENT_QUOTES, 'UTF-8') ?>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                        <p class="card-text small">
                            <?= nl2br(htmlspecialchars(mb_substr($p['content'], 0, 220), ENT_QUOTES, 'UTF-8')) ?><?= mb_strlen($p['content']) > 220 ? '…' : '' ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

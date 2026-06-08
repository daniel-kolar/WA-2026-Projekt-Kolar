<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$typeLabels = [
    'acoustic'  => 'Akustická',
    'electric'  => 'Elektrická',
    'classical' => 'Klasická',
    'bass'      => 'Baskytara',
];
$difficultyLabels = [
    'beginner'     => 'Začátečník',
    'intermediate' => 'Středně pokročilý',
    'advanced'     => 'Pokročilý',
];
?>

<section class="hero p-4 p-md-5 mb-4 text-center text-md-start">
    <div class="d-flex flex-column flex-md-row align-items-center gap-4">
        <div class="brand-hero flex-shrink-0">
            <?php $size = 120; $class = 'brand-mark'; include __DIR__ . '/../partials/logo-mark.php'; ?>
        </div>
        <div>
            <h1 class="display-5 fw-bold mb-2">TabStock</h1>
            <p class="lead text-muted mb-2">Guitars · Tabs · Community</p>
            <p class="mb-3">
                Spravujte své kytary, ukládejte tabulatury oblíbených skladeb a pište o koncertech,
                na kterých jste byli.
            </p>
            <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars" class="btn btn-primary me-2">Procházet kytary</a>
            <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/posts" class="btn btn-outline-secondary">Číst blog</a>
        </div>
    </div>
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="h4 mb-0">Nejnovější příspěvky</h2>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/posts" class="small">Vše na blogu →</a>
    </div>
    <?php if (empty($latestPosts)): ?>
        <p class="text-muted"><em>Zatím žádné příspěvky.</em></p>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-3 g-3">
            <?php foreach ($latestPosts as $p): ?>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="h6 card-title">
                                <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/posts/show/<?= (int)$p['id'] ?>"
                                   class="text-decoration-none">
                                    <?= htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </h3>
                            <p class="text-muted small mb-2">
                                <?= htmlspecialchars($p['author_username'], ENT_QUOTES, 'UTF-8') ?>
                                · <?= htmlspecialchars(date('j. n. Y', strtotime($p['created_at'])), ENT_QUOTES, 'UTF-8') ?>
                                · <?= (int)$p['comment_count'] ?> komentářů
                            </p>
                            <p class="card-text small">
                                <?= nl2br(htmlspecialchars(mb_substr($p['content'], 0, 160), ENT_QUOTES, 'UTF-8')) ?><?= mb_strlen($p['content']) > 160 ? '…' : '' ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="h4 mb-0">Nejnovější kytary</h2>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars" class="small">Všechny kytary →</a>
    </div>
    <?php if (empty($latestGuitars)): ?>
        <p class="text-muted"><em>Zatím žádné kytary.</em></p>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
            <?php foreach ($latestGuitars as $g): ?>
                <div class="col">
                    <div class="card h-100">
                        <?php if (!empty($g['image_path'])): ?>
                            <img class="card-img-top card-img-thumb"
                                 src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/uploads/guitars/<?= htmlspecialchars($g['image_path'], ENT_QUOTES, 'UTF-8') ?>"
                                 alt="">
                        <?php endif; ?>
                        <div class="card-body">
                            <h3 class="h6 card-title">
                                <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars/show/<?= (int)$g['id'] ?>"
                                   class="text-decoration-none">
                                    <?= htmlspecialchars($g['brand'] . ' ' . $g['model'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </h3>
                            <p class="small text-muted mb-1">
                                <?= htmlspecialchars($typeLabels[$g['type']] ?? $g['type'], ENT_QUOTES, 'UTF-8') ?>
                                <?php if (!empty($g['year'])): ?> · <?= (int)$g['year'] ?><?php endif; ?>
                            </p>
                            <p class="small text-muted mb-0">
                                Vlastník: <?= htmlspecialchars($g['owner_username'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="h4 mb-0">Nejnovější taby</h2>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/tabs" class="small">Všechny taby →</a>
    </div>
    <?php if (empty($latestTabs)): ?>
        <p class="text-muted"><em>Zatím žádné taby.</em></p>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
            <?php foreach ($latestTabs as $t): ?>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="h6 card-title">
                                <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/tabs/show/<?= (int)$t['id'] ?>"
                                   class="text-decoration-none">
                                    <?= htmlspecialchars($t['song_title'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </h3>
                            <p class="small mb-1"><?= htmlspecialchars($t['artist'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="small text-muted mb-1">
                                <?= htmlspecialchars($difficultyLabels[$t['difficulty']] ?? $t['difficulty'], ENT_QUOTES, 'UTF-8') ?>
                                · Ladění: <?= htmlspecialchars($t['tuning'], ENT_QUOTES, 'UTF-8') ?>
                                <?php if ((int)$t['capo'] > 0): ?> · Kapodastr: <?= (int)$t['capo'] ?>. lad.<?php endif; ?>
                            </p>
                            <p class="small text-muted mb-0">
                                Autor zápisu: <?= htmlspecialchars($t['owner_username'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$heading = $heading ?? 'Taby';
$difficultyLabels = [
    'beginner'     => 'Začátečník',
    'intermediate' => 'Středně pokročilý',
    'advanced'     => 'Pokročilý',
];
?>

<div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h1>
        <div class="text-muted small">
            <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/tabs">Všechny</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                · <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/tabs/mine">Moje taby</a>
            <?php endif; ?>
        </div>
    </div>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/tabs/create" class="btn btn-primary">Přidat tab</a>
    <?php endif; ?>
</div>

<?php if (empty($tabs)): ?>
    <p class="text-muted"><em>Žádné taby k zobrazení.</em></p>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <?php foreach ($tabs as $t): ?>
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h6 card-title">
                            <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/tabs/show/<?= (int)$t['id'] ?>"
                               class="text-decoration-none">
                                <?= htmlspecialchars($t['song_title'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </h2>
                        <p class="mb-1"><?= htmlspecialchars($t['artist'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="small text-muted mb-0">
                            <?= htmlspecialchars($difficultyLabels[$t['difficulty']] ?? $t['difficulty'], ENT_QUOTES, 'UTF-8') ?>
                            · Ladění: <?= htmlspecialchars($t['tuning'], ENT_QUOTES, 'UTF-8') ?>
                            <?php if ((int)$t['capo'] > 0): ?> · Kapodastr: <?= (int)$t['capo'] ?>. lad.<?php endif; ?>
                        </p>
                    </div>
                    <div class="card-footer text-muted small">
                        Autor zápisu: <?= htmlspecialchars($t['owner_username'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

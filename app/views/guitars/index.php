<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$heading = $heading ?? 'Kytary';
$typeLabels = [
    'acoustic'  => 'Akustická',
    'electric'  => 'Elektrická',
    'classical' => 'Klasická',
    'bass'      => 'Baskytara',
];
?>

<div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h1>
        <div class="text-muted small">
            <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars">Všechny</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                · <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars/mine">Moje kytary</a>
            <?php endif; ?>
        </div>
    </div>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars/create" class="btn btn-primary">Přidat kytaru</a>
    <?php endif; ?>
</div>

<?php if (empty($guitars)): ?>
    <p class="text-muted"><em>Žádné kytary k zobrazení.</em></p>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <?php foreach ($guitars as $g): ?>
            <div class="col">
                <div class="card h-100">
                    <?php if (!empty($g['image_path'])): ?>
                        <img class="card-img-top card-img-thumb"
                             src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/uploads/guitars/<?= htmlspecialchars($g['image_path'], ENT_QUOTES, 'UTF-8') ?>"
                             alt="">
                    <?php endif; ?>
                    <div class="card-body">
                        <h2 class="h6 card-title">
                            <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars/show/<?= (int)$g['id'] ?>"
                               class="text-decoration-none">
                                <?= htmlspecialchars($g['brand'] . ' ' . $g['model'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </h2>
                        <p class="small mb-1">
                            <?= htmlspecialchars($typeLabels[$g['type']] ?? $g['type'], ENT_QUOTES, 'UTF-8') ?>
                            <?php if (!empty($g['year'])): ?> · <?= (int)$g['year'] ?><?php endif; ?>
                            <?php if ($g['color'] !== ''): ?> · <?= htmlspecialchars($g['color'], ENT_QUOTES, 'UTF-8') ?><?php endif; ?>
                        </p>
                    </div>
                    <div class="card-footer text-muted small">
                        Vlastník: <?= htmlspecialchars($g['owner_username'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

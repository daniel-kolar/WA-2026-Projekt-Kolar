<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$typeLabels = [
    'acoustic'  => 'Akustická',
    'electric'  => 'Elektrická',
    'classical' => 'Klasická',
    'bass'      => 'Baskytara',
];
$guitar    = $guitar ?? [];
$isOwner   = isset($_SESSION['user_id']) && isset($guitar['user_id']) && (int)$_SESSION['user_id'] === (int)$guitar['user_id'];
$isAdmin   = ($_SESSION['role'] ?? null) === 'admin';
$canManage = $isOwner || $isAdmin;
$canReview = $canReview ?? false;
$reviews   = $reviews ?? [];
$userReview = $userReview ?? null;
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars">Kytary</a></li>
        <li class="breadcrumb-item active" aria-current="page">
            <?= htmlspecialchars($guitar['brand'] . ' ' . $guitar['model'], ENT_QUOTES, 'UTF-8') ?>
        </li>
    </ol>
</nav>

<h1 class="h3"><?= htmlspecialchars($guitar['brand'] . ' ' . $guitar['model'], ENT_QUOTES, 'UTF-8') ?></h1>

<?php if (!empty($guitar['image_path'])): ?>
    <p>
        <img class="detail-image"
             src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/uploads/guitars/<?= htmlspecialchars($guitar['image_path'], ENT_QUOTES, 'UTF-8') ?>"
             alt="<?= htmlspecialchars($guitar['brand'] . ' ' . $guitar['model'], ENT_QUOTES, 'UTF-8') ?>">
    </p>
<?php endif; ?>

<dl class="row mb-3">
    <dt class="col-sm-3">Typ</dt>
    <dd class="col-sm-9"><?= htmlspecialchars($typeLabels[$guitar['type']] ?? $guitar['type'], ENT_QUOTES, 'UTF-8') ?></dd>
    <?php if (!empty($guitar['year'])): ?>
        <dt class="col-sm-3">Rok</dt>
        <dd class="col-sm-9"><?= (int)$guitar['year'] ?></dd>
    <?php endif; ?>
    <?php if ($guitar['color'] !== ''): ?>
        <dt class="col-sm-3">Barva</dt>
        <dd class="col-sm-9"><?= htmlspecialchars($guitar['color'], ENT_QUOTES, 'UTF-8') ?></dd>
    <?php endif; ?>
    <dt class="col-sm-3">Vlastník</dt>
    <dd class="col-sm-9"><?= htmlspecialchars($guitar['owner_username'], ENT_QUOTES, 'UTF-8') ?></dd>
</dl>

<?php if (!empty($guitar['description'])): ?>
    <h2 class="h5">Popis</h2>
    <p class="post-body"><?= nl2br(htmlspecialchars($guitar['description'], ENT_QUOTES, 'UTF-8')) ?></p>
<?php endif; ?>

<?php if ($canManage): ?>
    <div class="d-flex gap-2 mt-3 align-items-center">
        <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars/edit/<?= (int)$guitar['id'] ?>"
           class="btn btn-outline-primary btn-sm">Upravit</a>
        <form method="post"
              action="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars/delete/<?= (int)$guitar['id'] ?>"
              onsubmit="return confirm('Opravdu smazat tuto kytaru?');">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="btn btn-outline-danger btn-sm">Smazat</button>
        </form>
        <?php if (!$isOwner && $isAdmin): ?>
            <span class="badge bg-warning text-dark">admin akce</span>
        <?php endif; ?>
    </div>
<?php endif; ?>

<hr class="my-4">

<section>
    <?php
    $reviewCount = count($reviews);
    $avgRating = $reviewCount > 0
        ? array_sum(array_map(fn($r) => (int)$r['rating'], $reviews)) / $reviewCount
        : null;
    // Czech plural: 1 = recenze, 2-4 = recenze, 5+ = recenzí.
    $reviewWord = $reviewCount === 1 ? 'recenze' : ($reviewCount < 5 ? 'recenze' : 'recenzí');
    ?>
    <div class="d-flex flex-wrap align-items-baseline gap-3 mb-3">
        <h2 class="h5 mb-0">Recenze</h2>
        <?php if ($avgRating !== null): ?>
            <span class="rating-summary">
                <span class="rating-star">★</span>
                <strong class="fs-5"><?= htmlspecialchars(number_format($avgRating, 1, ',', ''), ENT_QUOTES, 'UTF-8') ?></strong>
                <span class="text-muted">/ 10</span>
                <span class="text-muted ms-1">(<?= $reviewCount ?> <?= $reviewWord ?>)</span>
            </span>
        <?php else: ?>
            <span class="text-muted small">Zatím žádné hodnocení</span>
        <?php endif; ?>
    </div>

    <?php if ($canReview): ?>
        <form method="post"
              action="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/guitars/review/<?= (int)$guitar['id'] ?>"
              class="card card-body mb-4">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="rating" class="form-label">Hodnocení</label>
                    <select class="form-select" id="rating" name="rating" required>
                        <option value="">— vyber —</option>
                        <?php for ($i = 10; $i >= 1; $i--): ?>
                            <option value="<?= $i ?>"><?= $i ?> / 10</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-9">
                    <label for="review-content" class="form-label">Tvoje recenze</label>
                    <textarea class="form-control" id="review-content" name="content"
                              rows="3" required maxlength="1000"
                              placeholder="Jak jsi s kytarou spokojený/á? (max 1000 znaků)"></textarea>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary btn-sm">Odeslat recenzi</button>
            </div>
        </form>
    <?php elseif (isset($_SESSION['user_id']) && $userReview !== null): ?>
        <p class="text-muted small mb-3">
            <em>Tuto kytaru jsi už recenzoval/a. Pro novou ji nejdřív smaž (níže).</em>
        </p>
    <?php elseif (!isset($_SESSION['user_id'])): ?>
        <p class="text-muted small mb-3">
            <em>Pro přidání recenze se
                <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/auth/login">přihlaste</a>.</em>
        </p>
    <?php endif; ?>

    <?php if (empty($reviews)): ?>
        <p class="text-muted"><em>Zatím žádné recenze.</em></p>
    <?php else: ?>
        <div class="d-flex flex-column gap-2">
            <?php foreach ($reviews as $r):
                $canDeleteReview = isset($_SESSION['user_id']) && (
                    (int)$_SESSION['user_id'] === (int)$r['user_id'] ||
                    (int)$_SESSION['user_id'] === (int)$guitar['user_id'] ||
                    $isAdmin
                );
            ?>
                <div class="card review-card">
                    <div class="card-body py-2 px-3">
                        <p class="small text-muted mb-1">
                            <strong><?= htmlspecialchars($r['author_username'], ENT_QUOTES, 'UTF-8') ?></strong>
                            · <span class="rating-star">★</span> <strong><?= (int)$r['rating'] ?></strong><span class="text-muted">/10</span>
                            · <?= htmlspecialchars(date('j. n. Y H:i', strtotime($r['created_at'])), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <p class="mb-1"><?= nl2br(htmlspecialchars($r['content'], ENT_QUOTES, 'UTF-8')) ?></p>
                        <?php if ($canDeleteReview): ?>
                            <form method="post"
                                  action="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/reviews/delete/<?= (int)$r['id'] ?>"
                                  class="d-inline"
                                  onsubmit="return confirm('Smazat tuto recenzi?');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="btn btn-link btn-sm text-danger p-0">Smazat recenzi</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

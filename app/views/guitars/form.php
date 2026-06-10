<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$typeLabels = [
    'acoustic'  => 'Akustická',
    'electric'  => 'Elektrická',
    'classical' => 'Klasická',
    'bass'      => 'Baskytara',
];
$types = $types ?? array_keys($typeLabels);
$old = $old ?? [];
$maxYear = (int)date('Y') + 1;
$mode = $mode ?? 'create';
$guitarId = isset($guitarId)
    ? (int)$guitarId
    : (int)($guitar['id'] ?? 0);
$cancelUrl = $mode === 'edit' && $guitarId > 0
    ? $base . '/guitars/show/' . $guitarId
    : $base . '/guitars';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-3"><?= $mode === 'create' ? 'Přidat kytaru' : 'Upravit kytaru' ?></h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="brand" class="form-label">Značka</label>
                    <input type="text" class="form-control" id="brand" name="brand" maxlength="100" required
                           value="<?= htmlspecialchars($old['brand'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-6">
                    <label for="model" class="form-label">Model</label>
                    <input type="text" class="form-control" id="model" name="model" maxlength="100" required
                           value="<?= htmlspecialchars($old['model'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-4">
                    <label for="type" class="form-label">Typ</label>
                    <select class="form-select" id="type" name="type" required>
                        <?php foreach ($types as $t): ?>
                            <option value="<?= htmlspecialchars($t, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $old['type'] === $t ? 'selected' : '' ?>>
                                <?= htmlspecialchars($typeLabels[$t] ?? $t, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="year" class="form-label">Rok <span class="text-muted small">(volitelné)</span></label>
                    <input type="number" class="form-control" id="year" name="year" min="1900" max="<?= $maxYear ?>"
                           value="<?= htmlspecialchars((string)($old['year'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-4">
                    <label for="color" class="form-label">Barva <span class="text-muted small">(volitelné)</span></label>
                    <input type="text" class="form-control" id="color" name="color" maxlength="50"
                           value="<?= htmlspecialchars($old['color'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-12">
                    <label for="description" class="form-label">Popis <span class="text-muted small">(volitelné)</span></label>
                    <textarea class="form-control" id="description" name="description" rows="5"><?= htmlspecialchars($old['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="col-12">
                    <label for="image" class="form-label">Obrázek</label>
                    <input type="file" class="form-control" id="image" name="image"
                           accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">JPEG / PNG / WEBP, maximálně 2 MB.</div>
                </div>

                <?php if (!empty($currentImage)): ?>
                    <div class="col-12">
                        <div class="border rounded p-2 d-inline-block">
                            <div class="small text-muted mb-1">Stávající obrázek (nový jej přepíše):</div>
                            <img class="card-img-thumb rounded"
                                 src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/uploads/guitars/<?= htmlspecialchars($currentImage, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="">
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><?= $mode === 'create' ? 'Přidat kytaru' : 'Uložit změny' ?></button>
                <a href="<?= htmlspecialchars($cancelUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary">Zrušit</a>
            </div>
        </form>
    </div>
</div>

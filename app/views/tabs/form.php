<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$mode = $mode ?? 'create';
$old = $old ?? [];
if (!is_array($old)) {
    $old = [];
}
$tabId = $tabId ?? $old['id'] ?? null;
$difficultyLabels = [
    'beginner'     => 'Začátečník',
    'intermediate' => 'Středně pokročilý',
    'advanced'     => 'Pokročilý',
];
$difficulties = $difficulties ?? array_keys($difficultyLabels);
$cancelUrl = $mode === 'edit' && $tabId
    ? $base . '/tabs/show/' . (int)$tabId
    : $base . '/tabs';
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <h1 class="h3 mb-3"><?= $mode === 'create' ? 'Přidat tab' : 'Upravit tab' ?></h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="song_title" class="form-label">Název skladby</label>
                    <input type="text" class="form-control" id="song_title" name="song_title" maxlength="150" required
                           value="<?= htmlspecialchars($old['song_title'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-6">
                    <label for="artist" class="form-label">Interpret</label>
                    <input type="text" class="form-control" id="artist" name="artist" maxlength="150" required
                           value="<?= htmlspecialchars($old['artist'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-5">
                    <label for="tuning" class="form-label">Ladění</label>
                    <input type="text" class="form-control" id="tuning" name="tuning" maxlength="50"
                           value="<?= htmlspecialchars($old['tuning'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <div class="form-text">Např. Standard E, Drop D, DADGAD.</div>
                </div>
                <div class="col-md-3">
                    <label for="capo" class="form-label">Kapodastr</label>
                    <input type="number" class="form-control" id="capo" name="capo" min="0" max="24" required
                           value="<?= htmlspecialchars($old['capo'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <div class="form-text">0 = bez kapodastru.</div>
                </div>
                <div class="col-md-4">
                    <label for="difficulty" class="form-label">Obtížnost</label>
                    <select class="form-select" id="difficulty" name="difficulty" required>
                        <?php foreach ($difficulties as $d): ?>
                            <option value="<?= htmlspecialchars($d, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $old['difficulty'] === $d ? 'selected' : '' ?>>
                                <?= htmlspecialchars($difficultyLabels[$d] ?? $d, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label for="content" class="form-label">Obsah tabu</label>
                    <textarea class="form-control tab-textarea" id="content" name="content" rows="18" required><?= htmlspecialchars($old['content'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><?= $mode === 'create' ? 'Přidat tab' : 'Uložit změny' ?></button>
                <a href="<?= htmlspecialchars($cancelUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary">Zrušit</a>
            </div>
        </form>
    </div>
</div>

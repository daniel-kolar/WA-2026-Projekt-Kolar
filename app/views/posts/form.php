<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$mode = isset($mode) ? $mode : 'create';
$postId = isset($postId) ? (int)$postId : null;
$cancelUrl = $mode === 'edit' && $postId
    ? $base . '/posts/show/' . $postId
    : $base . '/posts';
?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="h3 mb-3"><?= $mode === 'create' ? 'Nový příspěvek' : 'Upravit příspěvek' ?></h1>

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

            <div class="mb-3">
                <label for="title" class="form-label">Titulek</label>
                <input type="text" class="form-control" id="title" name="title" maxlength="200" required
                       value="<?= htmlspecialchars($old['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="row g-3">
                <div class="col-md-5">
                    <label for="event_date" class="form-label">Datum události <span class="text-muted small">(volitelné)</span></label>
                    <input type="date" class="form-control" id="event_date" name="event_date"
                           value="<?= htmlspecialchars($old['event_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-md-7">
                    <label for="location" class="form-label">Místo <span class="text-muted small">(volitelné)</span></label>
                    <input type="text" class="form-control" id="location" name="location" maxlength="150"
                           value="<?= htmlspecialchars($old['location'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <div class="mt-3 mb-3">
                <label for="content" class="form-label">Obsah příspěvku</label>
                <textarea class="form-control" id="content" name="content" rows="12" required><?= htmlspecialchars($old['content'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><?= $mode === 'create' ? 'Publikovat' : 'Uložit změny' ?></button>
                <a href="<?= htmlspecialchars($cancelUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary">Zrušit</a>
            </div>
        </form>
    </div>
</div>

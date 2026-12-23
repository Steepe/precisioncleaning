<?php
/** @var array $definitions */
/** @var array $values */
/** @var string $action */
/** @var string $title */
?>
<div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-2"><?= esc($title) ?></p>
        <h1 class="h2 mb-0"><?= esc($title) ?></h1>
    </div>
</div>

<form class="card shadow-sm p-4" method="post" action="<?= esc($action) ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <?php $currentGroup = null; ?>
        <?php foreach ($definitions as $key => $definition): ?>
            <?php $group = $definition['group'] ?? 'General'; ?>
            <?php if ($group !== $currentGroup): $currentGroup = $group; ?>
                <div class="col-12 mt-4 mb-1">
                    <h2 class="h6 text-uppercase text-secondary fw-bold border-bottom pb-2 mb-0" style="letter-spacing:.08em;"><?= esc($group) ?></h2>
                </div>
            <?php endif; ?>
            <?php $value = old($key, $values[$key] ?? ''); ?>
            <div class="<?= ($definition['width'] ?? 'col-md-6') ?>">
                <label class="form-label fw-semibold" for="<?= esc($key) ?>"><?= esc($definition['label']) ?></label>
                <?php if (($definition['type'] ?? 'text') === 'textarea'): ?>
                    <textarea class="form-control" id="<?= esc($key) ?>" name="<?= esc($key) ?>" rows="3"><?= esc((string) $value) ?></textarea>
                <?php else: ?>
                    <input class="form-control" id="<?= esc($key) ?>" name="<?= esc($key) ?>" type="text" value="<?= esc((string) $value) ?>">
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-4">
        <button class="btn btn-primary" type="submit">Save changes</button>
    </div>
</form>

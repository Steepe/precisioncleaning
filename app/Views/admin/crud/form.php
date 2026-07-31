<?php
/** @var array $module */
/** @var array $record */
/** @var string $mode */
?>
<div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-2"><?= esc($module['title']) ?></p>
        <h1 class="h2 mb-0"><?= esc($mode === 'edit' ? 'Edit' : 'Create') ?> <?= esc($module['title']) ?></h1>
    </div>
    <a class="btn btn-outline-secondary" href="<?= site_url('admin/' . $module['slug']) ?>">Back</a>
</div>

<form class="card shadow-sm p-4" method="post" action="<?= esc($mode === 'edit' ? site_url('admin/' . $module['slug'] . '/' . $record['id'] . '/update') : site_url('admin/' . $module['slug'] . '/store')) ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <?php foreach ($module['fields'] as $field): ?>
            <?php
            $name = $field['name'];
            $type = $field['type'] ?? 'text';
            $value = old($name, $record[$name] ?? ($field['default'] ?? ''));
            ?>
            <div class="<?= ($field['width'] ?? 'col-md-6') ?>">
                <label class="form-label fw-semibold" for="<?= esc($name) ?>"><?= esc($field['label']) ?></label>
                <?php if ($type === 'textarea' || $type === 'richtext'): ?>
                    <textarea class="form-control" id="<?= esc($name) ?>" name="<?= esc($name) ?>" rows="<?= esc($field['rows'] ?? 4) ?>"><?= esc((string) $value) ?></textarea>
                <?php elseif ($type === 'select'): ?>
                    <select class="form-select" id="<?= esc($name) ?>" name="<?= esc($name) ?>">
                        <option value="">Select one</option>
                        <?php foreach (($field['options'] ?? []) as $optionValue => $optionLabel): ?>
                            <option value="<?= esc($optionValue) ?>" <?= (string) $value === (string) $optionValue ? 'selected' : '' ?>>
                                <?= esc($optionLabel) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php elseif ($type === 'checkbox'): ?>
                    <input type="hidden" name="<?= esc($name) ?>" value="0">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="<?= esc($name) ?>" name="<?= esc($name) ?>" value="1" <?= (int) $value === 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="<?= esc($name) ?>"><?= esc($field['checkboxLabel'] ?? 'Enabled') ?></label>
                    </div>
                <?php elseif ($type === 'number'): ?>
                    <input class="form-control" type="number" id="<?= esc($name) ?>" name="<?= esc($name) ?>" value="<?= esc((string) $value) ?>">
                <?php elseif ($type === 'date'): ?>
                    <input class="form-control" type="date" id="<?= esc($name) ?>" name="<?= esc($name) ?>" value="<?= esc((string) $value) ?>">
                <?php else: ?>
                    <input class="form-control" type="text" id="<?= esc($name) ?>" name="<?= esc($name) ?>" value="<?= esc((string) $value) ?>">
                <?php endif; ?>
                <?php if (! empty($field['help'])): ?>
                    <div class="form-text"><?= esc($field['help']) ?></div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn btn-outline-secondary" href="<?= site_url('admin/' . $module['slug']) ?>">Cancel</a>
    </div>
</form>

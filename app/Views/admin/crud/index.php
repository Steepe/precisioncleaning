<?php
/** @var array $module */
/** @var array $records */
?>
<div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-2"><?= esc($module['title']) ?></p>
        <h1 class="h2 mb-0"><?= esc($module['title']) ?></h1>
    </div>
    <?php if (($module['readOnly'] ?? false) !== true): ?>
        <a class="btn btn-primary" href="<?= site_url('admin/' . $module['slug'] . '/create') ?>">Add new</a>
    <?php endif; ?>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
            <tr>
                <?php foreach (($module['listFields'] ?? array_slice($module['fields'], 0, 4)) as $field): ?>
                    <th><?= esc($field['label']) ?></th>
                <?php endforeach; ?>
                <?php if (($module['readOnly'] ?? false) !== true): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($records as $record): ?>
                <tr>
                    <?php foreach (($module['listFields'] ?? array_slice($module['fields'], 0, 4)) as $field): ?>
                        <td><?= esc($record[$field['name']] ?? '') ?></td>
                    <?php endforeach; ?>
                    <?php if (($module['readOnly'] ?? false) !== true): ?>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/' . $module['slug'] . '/' . $record['id'] . '/edit') ?>">Edit</a>
                            <form class="d-inline" method="post" action="<?= site_url('admin/' . $module['slug'] . '/' . $record['id'] . '/delete') ?>" onsubmit="return confirm('Delete this record?');">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

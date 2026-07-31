<?php /** @var array $pages */ ?>
<div class="d-flex align-items-end justify-content-between mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-2">Pages</p>
        <h1 class="h2 mb-0">Pages</h1>
    </div>
    <a class="btn btn-primary" href="<?= site_url('admin/pages/create') ?>">Add page</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
            <tr>
                <th>Title</th>
                <th>Slug</th>
                <th>Active</th>
                <th>Order</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($pages as $page): ?>
                <tr>
                    <td><?= esc($page['title']) ?></td>
                    <td><?= esc($page['slug']) ?></td>
                    <td><?= esc($page['is_active']) ?></td>
                    <td><?= esc($page['sort_order']) ?></td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/pages/' . $page['id'] . '/edit') ?>">Edit</a>
                        <form class="d-inline" method="post" action="<?= site_url('admin/pages/' . $page['id'] . '/delete') ?>" onsubmit="return confirm('Delete this page?');">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

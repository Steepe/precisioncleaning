<?php /** @var array $users */ ?>
<?php /** @var array $groups */ ?>
<div class="d-flex align-items-end justify-content-between mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-2">Admin Accounts</p>
        <h1 class="h2 mb-0">Administrator accounts</h1>
    </div>
    <a class="btn btn-primary" href="<?= site_url('admin/admin-accounts/create') ?>">Create administrator</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
            <tr>
                <th>Email</th>
                <th>Groups</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= esc($user->email ?? '') ?></td>
                    <td>
                        <?php foreach ($user->groups ?? [] as $group): ?>
                            <span class="badge text-bg-primary"><?= esc($group) ?></span>
                        <?php endforeach; ?>
                    </td>
                    <td><?= ! empty($user->active) ? 'Active' : 'Inactive' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

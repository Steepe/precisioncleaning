<?php /** @var array $groups */ ?>
<?php /** @var string $action */ ?>
<div class="d-flex align-items-end justify-content-between mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-2">Admin Accounts</p>
        <h1 class="h2 mb-0">Create administrator</h1>
    </div>
    <a class="btn btn-outline-secondary" href="<?= site_url('admin/admin-accounts') ?>">Back</a>
</div>

<form class="card shadow-sm p-4" method="post" action="<?= esc($action) ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" value="<?= esc(old('email')) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Username</label>
            <input class="form-control" type="text" name="username" value="<?= esc(old('username')) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password">
        </div>
        <div class="col-12">
            <label class="form-label">Groups</label>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($groups as $group): ?>
                    <label class="btn btn-outline-primary">
                        <input type="checkbox" name="groups[]" value="<?= esc($group) ?>"> <?= esc($group) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="mt-4">
        <button class="btn btn-primary" type="submit">Create administrator</button>
    </div>
</form>

<?php

/** @var string $content */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Administration') ?> | <?= esc($siteName ?? 'Precision Sparkle Cleaning') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body class="admin-shell">
    <div class="admin-topbar border-bottom bg-white">
        <div class="container-fluid d-flex align-items-center justify-content-between py-3">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-primary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminNav">
                    Menu
                </button>
                <strong class="fs-5"><?= esc($siteName ?? 'Precision Sparkle Cleaning') ?></strong>
            </div>
            <div class="d-flex gap-2">
                <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('/') ?>" target="_blank">View site</a>
                <a class="btn btn-primary btn-sm" href="<?= site_url('logout') ?>">Logout</a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <aside class="col-lg-2 p-0">
                <div class="offcanvas-lg offcanvas-start admin-nav" tabindex="-1" id="adminNav">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title">Navigation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                    </div>
                    <div class="offcanvas-body d-flex flex-column gap-2 p-3">
                        <?php foreach ($adminMenu ?? [] as $item): ?>
                            <a class="admin-link" href="<?= esc($item['url']) ?>"><?= esc($item['label']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>
            <main class="col-lg-10 px-0">
                <div class="p-3 p-lg-4">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                    <?php endif; ?>
                    <?= $content ?>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script defer src="<?= base_url('assets/js/admin.js') ?>"></script>
</body>
</html>

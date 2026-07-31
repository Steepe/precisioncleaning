<?php /** @var array $assets */ ?>
<div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-2">Media</p>
        <h1 class="h2 mb-0">Media library</h1>
    </div>
</div>

<form class="card shadow-sm p-4 mb-4" method="post" action="<?= site_url('admin/media/upload') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-5">
            <label class="form-label fw-semibold" for="asset">Image file</label>
            <input class="form-control" type="file" id="asset" name="asset" accept="image/jpeg,image/png,image/webp" required>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold" for="alt_text">Alt text</label>
            <input class="form-control" type="text" id="alt_text" name="alt_text" value="<?= esc(old('alt_text')) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold" for="caption">Caption</label>
            <input class="form-control" type="text" id="caption" name="caption" value="<?= esc(old('caption')) ?>">
        </div>
    </div>
    <div class="mt-3">
        <button class="btn btn-primary" type="submit">Upload image</button>
    </div>
</form>

<div class="row g-3">
    <?php foreach ($assets as $asset): ?>
        <div class="col-md-4 col-xl-3">
            <div class="card shadow-sm h-100">
                <img src="<?= cms_media_url((int) $asset['id']) ?>" class="card-img-top" alt="<?= esc($asset['alt_text'] ?? $asset['original_name']) ?>">
                <div class="card-body">
                    <div class="small text-muted"><?= esc($asset['original_name']) ?></div>
                    <div class="small"><?= esc($asset['mime_type']) ?></div>
                </div>
                <div class="card-footer bg-white">
                    <form method="post" action="<?= site_url('admin/media/' . $asset['id'] . '/delete') ?>" onsubmit="return confirm('Delete this media file?');">
                        <?= csrf_field() ?>
                        <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

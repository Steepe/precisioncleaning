<?php
/** @var array $sections */
/** @var array $mediaAssets */
/** @var string $action */
?>
<div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-2">Homepage</p>
        <h1 class="h2 mb-0">Homepage sections</h1>
    </div>
    <button class="btn btn-primary" type="button" data-add-section>Add section</button>
</div>

<form class="card shadow-sm p-4" method="post" action="<?= esc($action) ?>">
    <?= csrf_field() ?>
    <div class="stack" data-section-list>
        <?php foreach ($sections as $index => $section): ?>
            <div class="border rounded-4 p-3 bg-white" data-section-item>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Section type</label>
                        <select class="form-select" name="sections[<?= $index ?>][section_key]">
                            <?php foreach (cms_config()->sectionTypes as $key => $label): ?>
                                <option value="<?= esc($key) ?>" <?= ($section['section_key'] ?? '') === $key ? 'selected' : '' ?>>
                                    <?= esc($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Heading</label>
                        <input class="form-control" type="text" name="sections[<?= $index ?>][heading]" value="<?= esc($section['heading'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Subheading</label>
                        <input class="form-control" type="text" name="sections[<?= $index ?>][subheading]" value="<?= esc($section['subheading'] ?? '') ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sort order</label>
                        <input class="form-control" type="number" name="sections[<?= $index ?>][sort_order]" value="<?= esc((string) ($section['sort_order'] ?? 0)) ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Body</label>
                        <textarea class="form-control" rows="4" name="sections[<?= $index ?>][body]"><?= esc($section['body'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Image</label>
                        <select class="form-select" name="sections[<?= $index ?>][image_id]">
                            <option value="">No image</option>
                            <?php foreach ($mediaAssets as $asset): ?>
                                <option value="<?= esc($asset['id']) ?>" <?= (string) ($section['image_id'] ?? '') === (string) $asset['id'] ? 'selected' : '' ?>>
                                    <?= esc($asset['original_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">CTA label</label>
                        <input class="form-control" type="text" name="sections[<?= $index ?>][cta_label]" value="<?= esc($section['cta_label'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">CTA URL</label>
                        <input class="form-control" type="text" name="sections[<?= $index ?>][cta_url]" value="<?= esc($section['cta_url'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="sections[<?= $index ?>][is_enabled]" value="1" <?= ! empty($section['is_enabled']) ? 'checked' : '' ?>>
                            <label class="form-check-label">Enabled</label>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <template data-section-template>
        <div class="border rounded-4 p-3 bg-white" data-section-item>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Section type</label>
                    <select class="form-select" data-name="section_key">
                        <?php foreach (cms_config()->sectionTypes as $key => $label): ?>
                            <option value="<?= esc($key) ?>"><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Heading</label>
                    <input class="form-control" type="text" data-name="heading">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Subheading</label>
                    <input class="form-control" type="text" data-name="subheading">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sort order</label>
                    <input class="form-control" type="number" data-name="sort_order" value="0">
                </div>
                <div class="col-12">
                    <label class="form-label">Body</label>
                    <textarea class="form-control" rows="4" data-name="body"></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Image</label>
                    <select class="form-select" data-name="image_id">
                        <option value="">No image</option>
                        <?php foreach ($mediaAssets as $asset): ?>
                            <option value="<?= esc($asset['id']) ?>"><?= esc($asset['original_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">CTA label</label>
                    <input class="form-control" type="text" data-name="cta_label">
                </div>
                <div class="col-md-4">
                    <label class="form-label">CTA URL</label>
                    <input class="form-control" type="text" data-name="cta_url">
                </div>
                <div class="col-md-3">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" value="1" data-name="is_enabled" checked>
                        <label class="form-check-label">Enabled</label>
                    </div>
                </div>
            </div>
        </div>
    </template>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Save Homepage</button>
    </div>
</form>

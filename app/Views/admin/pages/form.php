<?php
/** @var array $record */
/** @var array $sections */
/** @var array $mediaAssets */
/** @var string $mode */
/** @var string $action */
?>
<div class="d-flex align-items-end justify-content-between mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-2">Pages</p>
        <h1 class="h2 mb-0"><?= esc($mode === 'edit' ? 'Edit page' : 'Create page') ?></h1>
    </div>
    <a class="btn btn-outline-secondary" href="<?= site_url('admin/pages') ?>">Back</a>
</div>

<form class="card shadow-sm p-4" method="post" action="<?= esc($action) ?>">
    <?= csrf_field() ?>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label">Title</label>
            <input class="form-control" type="text" name="title" value="<?= esc(old('title', $record['title'] ?? '')) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Slug</label>
            <input class="form-control" type="text" name="slug" value="<?= esc(old('slug', $record['slug'] ?? '')) ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Summary</label>
            <textarea class="form-control" rows="3" name="summary"><?= esc(old('summary', $record['summary'] ?? '')) ?></textarea>
        </div>
        <div class="col-12">
            <label class="form-label">Body</label>
            <textarea class="form-control" rows="6" name="body"><?= esc(old('body', $record['body'] ?? '')) ?></textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Hero image</label>
            <select class="form-select" name="hero_image_id">
                <option value="">No image</option>
                <?php foreach ($mediaAssets as $asset): ?>
                    <option value="<?= esc($asset['id']) ?>" <?= (string) old('hero_image_id', $record['hero_image_id'] ?? '') === (string) $asset['id'] ? 'selected' : '' ?>>
                        <?= esc($asset['original_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Layout variant</label>
            <input class="form-control" type="text" name="layout_variant" value="<?= esc(old('layout_variant', $record['layout_variant'] ?? 'default')) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Sort order</label>
            <input class="form-control" type="number" name="sort_order" value="<?= esc((string) old('sort_order', $record['sort_order'] ?? 0)) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">SEO title</label>
            <input class="form-control" type="text" name="seo_title" value="<?= esc(old('seo_title', $record['seo_title'] ?? '')) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">SEO description</label>
            <input class="form-control" type="text" name="seo_description" value="<?= esc(old('seo_description', $record['seo_description'] ?? '')) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">SEO robots</label>
            <input class="form-control" type="text" name="seo_robots" value="<?= esc(old('seo_robots', $record['seo_robots'] ?? 'index,follow')) ?>">
        </div>
        <div class="col-md-2">
            <div class="form-check mt-4">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" <?= (int) old('is_active', $record['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
                <label class="form-check-label">Active</label>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Sections</h2>
        <button class="btn btn-outline-primary" type="button" data-add-section>Add section</button>
    </div>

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
        <button class="btn btn-primary" type="submit">Save page</button>
        <a class="btn btn-outline-secondary" href="<?= site_url('admin/pages') ?>">Cancel</a>
    </div>
</form>

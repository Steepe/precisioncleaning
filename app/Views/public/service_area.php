<?php /** @var array $area */ ?>
<section class="section hero hero-page">
    <div class="container">
        <p class="eyebrow">Service Area</p>
        <h1><?= esc($area['title']) ?></h1>
        <p class="lead"><?= esc($area['summary'] ?? '') ?></p>
        <?php if (! empty($area['image_id'])): ?>
            <img class="hero-media" src="<?= cms_media_url((int) $area['image_id']) ?>" alt="">
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="prose">
            <?= $area['body'] ? service('richTextSanitizer')->sanitize((string) $area['body']) : '' ?>
        </div>
    </div>
</section>

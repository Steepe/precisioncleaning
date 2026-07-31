<?php /** @var array $service */ ?>
<section class="section hero hero-page">
    <div class="container">
        <p class="eyebrow">Service</p>
        <h1><?= esc($service['title']) ?></h1>
        <p class="lead"><?= esc($service['summary'] ?? '') ?></p>
        <?php if (! empty($service['image_id'])): ?>
            <img class="hero-media" src="<?= cms_media_url((int) $service['image_id']) ?>" alt="">
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="prose">
            <?= $service['body'] ? service('richTextSanitizer')->sanitize((string) $service['body']) : '' ?>
        </div>
    </div>
</section>

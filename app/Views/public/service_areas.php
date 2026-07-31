<?php /** @var array $areas */ ?>
<section class="section hero hero-page">
    <div class="container">
        <p class="eyebrow">Service Areas</p>
        <h1>Local coverage with responsive scheduling.</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid cards-3">
                <?php foreach ($areas as $area): ?>
                    <a class="card card-link" href="<?= site_url('service-areas/' . $area['slug']) ?>">
                        <span class="card-kicker"><?= esc(trim(($area['city'] ?? '') . ' ' . ($area['state'] ?? ''))) ?></span>
                        <?php if (! empty($area['image_id'])): ?>
                            <img class="card-image" src="<?= cms_media_url((int) $area['image_id']) ?>" alt="">
                        <?php endif; ?>
                        <h2><?= esc($area['title']) ?></h2>
                        <p><?= esc(cms_excerpt($area['summary'] ?? $area['body'] ?? '', 160)) ?></p>
                    </a>
                <?php endforeach; ?>
        </div>
    </div>
</section>

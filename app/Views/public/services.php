<?php /** @var array $services */ ?>
<section class="section hero hero-page">
    <div class="container">
        <p class="eyebrow">Services</p>
        <h1>Designed service packages for consistent results.</h1>
        <p class="lead">Every service is structured, editable, and presented with clear expectations.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid cards-3">
                <?php foreach ($services as $service): ?>
                    <a class="card card-link" href="<?= site_url('services/' . $service['slug']) ?>">
                        <span class="card-kicker"><?= esc($service['price_label'] ?? 'Service') ?></span>
                        <?php if (! empty($service['image_id'])): ?>
                            <img class="card-image" src="<?= cms_media_url((int) $service['image_id']) ?>" alt="">
                        <?php endif; ?>
                        <h2><?= esc($service['title']) ?></h2>
                        <p><?= esc(cms_excerpt($service['summary'] ?? $service['body'] ?? '', 160)) ?></p>
                    </a>
                <?php endforeach; ?>
        </div>
    </div>
</section>

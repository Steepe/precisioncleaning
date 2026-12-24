<?php /** @var array $services */ ?>
<?php
$serviceImages = [
    'residential-cleaning' => 'residential-cleaning.jpg',
    'commercial-cleaning' => 'commercial-cleaning.jpg',
    'post-construction-cleaning' => 'post-construction-cleaning.jpg',
    'airbnb-cleaning' => 'airbnb-cleaning.jpg',
    'window-cleaning' => 'window-cleaning.jpg',
    'floor-care' => 'floor-care.jpg',
];
?>
<section class="section hero hero-page">
    <div class="container hero-page-grid">
        <div>
            <p class="eyebrow">Our services</p>
            <h1>Cleaning that fits the way you live and work.</h1>
            <p class="lead">From recurring home care to commercial cleaning and guest-ready rentals, choose a service built around the space, schedule, and standard you need.</p>
        </div>
        <figure class="hero-page-visual">
            <img src="<?= base_url('assets/images/hero-bg-dark.jpg') ?>" alt="Professional cleaner at work" fetchpriority="high">
        </figure>
    </div>
</section>

<section class="section section-muted">
    <div class="container">
        <div class="area-cards-head">
            <div>
                <p class="eyebrow">Built for real spaces</p>
                <h2>Clear scope. Consistent results.</h2>
            </div>
            <p>Every visit is planned around the details that make a space feel finished, fresh, and ready to use.</p>
        </div>
        <div class="grid cards-3">
            <?php foreach ($services as $service): ?>
                <?php $imageUrl = ! empty($service['image_id'])
                    ? cms_media_url((int) $service['image_id'])
                    : base_url('assets/images/' . ($serviceImages[$service['slug']] ?? 'closing-background.jpg')); ?>
                <a class="card card-link" href="<?= site_url('services/' . $service['slug']) ?>">
                    <span class="card-kicker"><?= esc($service['price_label'] ?? 'Service') ?></span>
                    <img class="card-image" src="<?= esc($imageUrl) ?>" alt="<?= esc($service['title']) ?>" loading="lazy">
                    <h2><?= esc($service['title']) ?></h2>
                    <p><?= esc(cms_excerpt($service['summary'] ?? $service['body'] ?? '', 160)) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

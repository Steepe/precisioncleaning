<?php /** @var array $areas */ ?>
<?php
$areaImages = [
    'toronto' => 'residential-cleaning.jpg',
    'north-york' => 'about-precision.jpg',
    'mississauga' => 'commercial-cleaning.jpg',
    'brampton' => 'move-in-move-out-cleaning.jpg',
    'vaughan' => 'window-cleaning.jpg',
    'scarborough' => 'floor-care.jpg',
];
?>
<section class="section hero hero-page">
    <div class="container hero-page-grid">
        <div>
            <p class="eyebrow">Toronto &amp; the GTA</p>
            <h1>Cleaning coverage across the GTA.</h1>
            <p class="lead">Reliable residential, commercial, Airbnb, post-construction, window, and floor care across Toronto, North York, Mississauga, Brampton, Vaughan, Scarborough, and surrounding areas.</p>
        </div>
        <figure class="hero-page-visual">
            <img src="<?= base_url('assets/images/closing-background.jpg') ?>" alt="Bright, professionally cleaned interior" fetchpriority="high">
        </figure>
    </div>
</section>

<section class="section area-intro">
    <div class="container area-intro-grid">
        <figure class="area-intro-media">
            <img src="<?= base_url('assets/images/about-precision.jpg') ?>" alt="Precision Sparkle cleaner preparing a space" loading="lazy">
        </figure>
        <div class="area-intro-copy">
            <p class="eyebrow">Local team. Consistent standard.</p>
            <h2>A cleaner space, wherever you are.</h2>
            <p>From condo turnovers and family homes to offices and post-construction sites, we bring the same careful process to every job. Tell us where you are, what needs attention, and when you need the space ready.</p>
            <ul class="check-list">
                <li>Homes, condos, offices, and retail spaces</li>
                <li>Short-term rental turnover cleaning</li>
                <li>Flexible scheduling across the GTA</li>
            </ul>
            <a class="button button-primary" href="<?= site_url('quote') ?>">Request a free quote</a>
        </div>
    </div>
</section>

<section class="section section-muted">
    <div class="container">
        <div class="area-cards-head">
            <div>
                <p class="eyebrow">Areas we serve</p>
                <h2>Close to home. Ready to help.</h2>
            </div>
            <p>Explore the local coverage available in your part of Toronto and the surrounding region.</p>
        </div>
        <div class="grid cards-3">
            <?php foreach ($areas as $area): ?>
                <?php $imageUrl = ! empty($area['image_id'])
                    ? cms_media_url((int) $area['image_id'])
                    : base_url('assets/images/' . ($areaImages[$area['slug']] ?? 'closing-background.jpg')); ?>
                <a class="card card-link" href="<?= site_url('service-areas/' . $area['slug']) ?>">
                    <span class="card-kicker"><?= esc(trim(($area['city'] ?? '') . ' ' . ($area['state'] ?? ''))) ?></span>
                    <img class="card-image" src="<?= esc($imageUrl) ?>" alt="Cleaning service in <?= esc($area['title']) ?>" loading="lazy">
                    <h2><?= esc($area['title']) ?></h2>
                    <p><?= esc(cms_excerpt($area['summary'] ?? $area['body'] ?? '', 160)) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="area-callout">
            <div>
                <h2>Do not see your neighbourhood?</h2>
                <p>We also serve surrounding GTA communities. Send your location and cleaning needs, and we will confirm availability.</p>
            </div>
            <a class="button button-primary" href="<?= site_url('quote') ?>">Get a free quote</a>
        </div>
    </div>
</section>

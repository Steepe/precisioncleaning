<?php /** @var array $area */ ?>
<?php
$areaImages = [
    'toronto' => 'residential-cleaning.jpg',
    'north-york' => 'about-precision.jpg',
    'mississauga' => 'commercial-cleaning.jpg',
    'brampton' => 'move-in-move-out-cleaning.jpg',
    'vaughan' => 'window-cleaning.jpg',
    'scarborough' => 'floor-care.jpg',
];
$areaImage = ! empty($area['image_id'])
    ? cms_media_url((int) $area['image_id'])
    : base_url('assets/images/' . ($areaImages[$area['slug']] ?? 'closing-background.jpg'));
?>
<section class="section hero hero-page">
    <div class="container hero-page-grid">
        <div>
            <p class="eyebrow">Toronto &amp; the GTA</p>
            <h1><?= esc($area['title']) ?></h1>
            <p class="lead"><?= esc($area['summary'] ?? '') ?></p>
        </div>
        <figure class="hero-page-visual">
            <img src="<?= esc($areaImage) ?>" alt="Cleaning service in <?= esc($area['title']) ?>" fetchpriority="high">
        </figure>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="prose">
            <?= $area['body'] ? service('richTextSanitizer')->sanitize((string) $area['body']) : '' ?>
        </div>
    </div>
</section>

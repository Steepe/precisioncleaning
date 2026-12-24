<?php /** @var array $service */ ?>
<?php
$serviceImages = [
    'residential-cleaning' => 'residential-cleaning.jpg',
    'commercial-cleaning' => 'commercial-cleaning.jpg',
    'post-construction-cleaning' => 'post-construction-cleaning.jpg',
    'airbnb-cleaning' => 'airbnb-cleaning.jpg',
    'window-cleaning' => 'window-cleaning.jpg',
    'floor-care' => 'floor-care.jpg',
];
$serviceImage = ! empty($service['image_id'])
    ? cms_media_url((int) $service['image_id'])
    : base_url('assets/images/' . ($serviceImages[$service['slug']] ?? 'closing-background.jpg'));
?>
<section class="section hero hero-page">
    <div class="container hero-page-grid">
        <div>
            <p class="eyebrow">Service</p>
            <h1><?= esc($service['title']) ?></h1>
            <p class="lead"><?= esc($service['summary'] ?? '') ?></p>
        </div>
        <figure class="hero-page-visual">
            <img src="<?= esc($serviceImage) ?>" alt="<?= esc($service['title']) ?>" fetchpriority="high">
        </figure>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="prose">
            <?= $service['body'] ? service('richTextSanitizer')->sanitize((string) $service['body']) : '' ?>
        </div>
    </div>
</section>

<?php
/** @var array $page */
/** @var array $sections */
?>
<section class="section hero hero-page">
    <div class="container">
        <p class="eyebrow"><?= esc($page['layout_variant'] ?? 'Page') ?></p>
        <h1><?= esc($page['title']) ?></h1>
        <?php if (! empty($page['summary'])): ?>
            <p class="lead"><?= esc($page['summary']) ?></p>
        <?php endif; ?>
        <?php if (! empty($page['hero_image_id'])): ?>
            <img class="hero-media" src="<?= cms_media_url((int) $page['hero_image_id']) ?>" alt="">
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($sections): ?>
            <div class="stack section-stack">
                <?php foreach ($sections as $section): ?>
                    <article class="content-block">
                        <p class="card-kicker"><?= esc($section['section_key']) ?></p>
                        <h2><?= esc($section['heading'] ?? 'Section') ?></h2>
                        <?php if (! empty($section['subheading'])): ?>
                            <p class="lead"><?= esc($section['subheading']) ?></p>
                        <?php endif; ?>
                        <?php if (! empty($section['image_id'])): ?>
                            <img class="content-media" src="<?= cms_media_url((int) $section['image_id']) ?>" alt="">
                        <?php endif; ?>
                        <div class="prose">
                            <?= $section['body'] ? service('richTextSanitizer')->sanitize((string) $section['body']) : '' ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="prose">
                <?= $page['body'] ? service('richTextSanitizer')->sanitize((string) $page['body']) : '' ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
/** @var array $services */
/** @var array $testimonials */

/* Everything on this page is CMS-driven: text comes from Site Settings
   (Admin → Site Settings → Homepage …), services from Admin → Services,
   testimonials from Admin → Testimonials. Defaults below preserve the
   flyer content when a setting has not been filled in yet. */
$set = static fn (string $key, string $default): string => (string) cms_setting($key, $default);

$phoneDisplay = cms_setting('contact.phone', '437-448-6479');
$phoneTel     = cms_setting('contact.phone_tel', '+1' . preg_replace('/\D+/', '', (string) $phoneDisplay));

$arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';

$slugImage = static function (string $slug): string {
    $known = ['residential-cleaning', 'commercial-cleaning', 'airbnb-cleaning', 'post-construction-cleaning', 'window-cleaning', 'floor-care', 'recurring-cleaning', 'deep-cleaning', 'move-in-move-out-cleaning'];
    $file = in_array($slug, $known, true) ? $slug : 'residential-cleaning';
    return base_url('assets/images/' . $file . '.jpg');
};

/* Services — from the CMS (Admin → Services); flyer set as fallback */
$serviceCards = ! empty($services)
    ? array_map(static fn ($s) => [
        'title' => $s['title'],
        'url'   => site_url('services/' . $s['slug']),
        'img'   => ! empty($s['image_id']) ? cms_media_url((int) $s['image_id']) : $slugImage($s['slug'] ?? ''),
        'blurb' => cms_excerpt($s['summary'] ?? $s['body'] ?? '', 130),
    ], $services)
    : [
        ['title' => 'Residential Cleaning', 'url' => site_url('services/residential-cleaning'), 'img' => base_url('assets/images/residential-cleaning.jpg'), 'blurb' => 'Regular, deep & move in/out cleaning for your home.'],
        ['title' => 'Commercial Cleaning', 'url' => site_url('services/commercial-cleaning'), 'img' => base_url('assets/images/commercial-cleaning.jpg'), 'blurb' => 'Offices, retail spaces & commercial buildings.'],
        ['title' => 'Post-Construction Cleaning', 'url' => site_url('services/post-construction-cleaning'), 'img' => base_url('assets/images/post-construction-cleaning.jpg'), 'blurb' => 'Removing dust and debris from construction sites.'],
        ['title' => 'Airbnb & Short-Term Rental Cleaning', 'url' => site_url('services/airbnb-cleaning'), 'img' => base_url('assets/images/airbnb-cleaning.jpg'), 'blurb' => 'Impress your guests with spotless spaces.'],
        ['title' => 'Window Cleaning', 'url' => site_url('services/window-cleaning'), 'img' => base_url('assets/images/window-cleaning.jpg'), 'blurb' => 'Streak-free shine for a brighter view.'],
        ['title' => 'Floor Care', 'url' => site_url('services/floor-care'), 'img' => base_url('assets/images/floor-care.jpg'), 'blurb' => 'Vacuuming, mopping, polishing & more.'],
    ];

$badges = [
    ['t' => $set('home.badge1_title', 'Trusted & Reliable'), 's' => $set('home.badge1_sub', 'On time, every time'), 'i' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>'],
    ['t' => $set('home.badge2_title', 'Attention to Detail'), 's' => $set('home.badge2_sub', 'The spots others skip'), 'i' => '<path d="M12 2 15 9l7 .8-5.3 4.7L18 22l-6-3.4L6 22l1.3-7.5L2 9.8 9 9Z"/>'],
    ['t' => $set('home.badge3_title', 'Eco-Friendly Products'), 's' => $set('home.badge3_sub', 'Safe for your space'), 'i' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10Z"/><path d="M2 21c0-3 1.9-5.4 5.1-6"/>'],
    ['t' => $set('home.badge4_title', 'Satisfaction Guaranteed'), 's' => $set('home.badge4_sub', 'We stand behind it'), 'i' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>'],
];

$propertyTypes = [
    ['label' => $set('home.type1_label', 'Offices'), 'img' => base_url('assets/images/commercial-cleaning.jpg')],
    ['label' => $set('home.type2_label', 'Homes'), 'img' => base_url('assets/images/residential-cleaning.jpg')],
    ['label' => $set('home.type3_label', 'Airbnb / Rentals'), 'img' => base_url('assets/images/airbnb-cleaning.jpg')],
];

$stats = [
    ['n' => $set('home.stat1_num', '6'), 'l' => $set('home.stat1_label', 'Cleaning Services')],
    ['n' => $set('home.stat2_num', '6'), 'l' => $set('home.stat2_label', 'GTA Regions Served')],
    ['n' => $set('home.stat3_num', '7'), 'l' => $set('home.stat3_label', 'Days a Week')],
    ['n' => $set('home.stat4_num', '100%'), 'l' => $set('home.stat4_label', 'Satisfaction Guaranteed')],
];

$areas = array_values(array_filter(array_map('trim', explode(',', $set('home.serving_areas', 'Toronto, North York, Mississauga, Brampton, Vaughan, Scarborough')))));

$reviewCards = ! empty($testimonials)
    ? array_map(static fn ($t) => [
        'quote'  => cms_excerpt($t['quote'] ?? '', 260),
        'name'   => $t['customer_name'] ?? '',
        'role'   => $t['company_name'] ?? '',
        'rating' => (int) ($t['rating'] ?? 5),
    ], $testimonials)
    : [
        ['quote' => 'They cleaned the places most services skip — baseboards, vents, the awkward corners. The result was spotless.', 'name' => 'Marcus D.', 'role' => 'Condo Owner, Toronto', 'rating' => 5],
        ['quote' => 'Reliable turnover cleaning for our rental. They work to our check-in schedule and the place is guest-ready every single time.', 'name' => 'Priya S.', 'role' => 'Short-Term Rental Host, North York', 'rating' => 5],
        ['quote' => 'Our office has never looked better. Clear communication, consistent standard, and they schedule around our hours.', 'name' => 'Janelle K.', 'role' => 'Office Manager, Mississauga', 'rating' => 5],
        ['quote' => 'Something was missed, I mentioned it, and they came straight back to make it right. That accountability is rare.', 'name' => 'Robert A.', 'role' => 'Homeowner, Scarborough', 'rating' => 5],
    ];
$reviewCards = array_slice($reviewCards, 0, 4);
?>
<!-- ═══════════ HERO ═══════════ -->
<section class="ps-hero">
    <div class="ps-hero-bg" aria-hidden="true"><img src="<?= base_url('assets/images/hero-bg-dark.jpg') ?>" alt=""></div>
    <div class="ps-hero-grid" aria-hidden="true"></div>
    <div class="ps-hero-accent" aria-hidden="true"></div>
    <div class="ps-hero-inner">
        <div class="ps-hero-copywrap">
            <div class="ps-hero-eyebrow"><?= esc($set('home.hero_eyebrow', 'Professional Cleaning · Toronto & the GTA')) ?></div>
            <h1 class="ps-h-xl"><?= esc($set('home.hero_title', 'Clean Spaces.')) ?><br><span class="ps-accent on-dark"><?= esc($set('home.hero_title_accent', 'Better Places.')) ?></span></h1>
            <p class="ps-hero-copy"><?= esc($set('home.hero_sub', 'Professional Cleaning You Can Trust. Quality You Can See.')) ?></p>
            <div class="ps-hero-cta">
                <a class="ps-btn ps-btn-cyan" href="<?= site_url('quote') ?>"><?= esc($set('home.hero_cta_label', 'Free Quote Today')) ?> <?= $arrow ?></a>
                <a class="ps-btn ps-btn-ghost-light" href="#services">Explore Our Services</a>
            </div>
        </div>
        <div class="ps-hero-card">
            <div class="ps-hero-card-ico">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <div>
                <b><?= esc($set('home.hero_badge_title', 'Spotless Results, Every Time!')) ?></b>
                <span><?= esc($set('home.hero_badge_sub', 'Homes · Offices · Rentals')) ?></span>
            </div>
        </div>
        <a class="ps-hero-cue" href="#services" aria-label="Scroll to content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
        </a>
    </div>
    <div class="ps-hero-strip">
        <div class="ps-hero-strip-inner" data-reveal-group>
            <?php foreach ($badges as $b): ?>
                <div class="ps-hero-feat">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><?= $b['i'] ?></svg>
                    <div><b><?= esc($b['t']) ?></b><span><?= esc($b['s']) ?></span></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════ ABOUT ═══════════ -->
<section class="ps-section">
    <div class="ps-shell ps-about">
        <div class="ps-about-media" data-reveal>
            <img src="<?= base_url('assets/images/about-precision.jpg') ?>" alt="Precision Sparkle cleaning team at work">
            <div class="ps-about-badge">
                <b>GTA</b>
                <span>Toronto &amp; the<br>surrounding region</span>
            </div>
        </div>
        <div data-reveal>
            <div class="ps-eyebrow">Precision Sparkle Cleaning</div>
            <h2 class="ps-h-lg">Quality You Can See<br>In Every Detail</h2>
            <p class="ps-lead ps-about-copy">
                Professional cleaning you can trust for homes, workplaces and short-term rentals across Toronto and the GTA — delivered with careful attention to every detail, and eco-friendly products that are safe for your space.
            </p>
            <ul class="ps-checklist">
                <?php foreach ($badges as $b): ?>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> <?= esc($b['t']) ?></li>
                <?php endforeach; ?>
            </ul>
            <a class="ps-btn ps-btn-primary" href="<?= site_url('quote') ?>">Get Your Free Quote <?= $arrow ?></a>
        </div>
    </div>
</section>

<!-- ═══════════ SERVICES ═══════════ -->
<section id="services" class="ps-section is-mist">
    <div class="ps-shell">
        <div class="ps-section-head is-center" data-reveal>
            <div class="ps-eyebrow is-center"><?= esc($set('home.services_eyebrow', 'Our Services')) ?></div>
            <h2 class="ps-h-lg"><?= esc($set('home.services_title', 'The Services We Provide')) ?></h2>
        </div>
        <div class="ps-services-grid" data-reveal-group>
            <?php foreach ($serviceCards as $i => $svc): ?>
                <a class="ps-svc" href="<?= esc($svc['url']) ?>">
                    <div class="ps-svc-media">
                        <img src="<?= esc($svc['img']) ?>" alt="<?= esc($svc['title']) ?>">
                        <span class="ps-svc-num"><?= sprintf('%02d', $i + 1) ?></span>
                    </div>
                    <div class="ps-svc-body">
                        <h3><?= esc($svc['title']) ?></h3>
                        <p><?= esc($svc['blurb']) ?></p>
                        <span class="ps-svc-link">Learn More <?= $arrow ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════ PROPERTY TYPES ═══════════ -->
<section class="ps-section">
    <div class="ps-shell">
        <div class="ps-section-head is-center" data-reveal>
            <div class="ps-eyebrow is-center"><?= esc($set('home.types_eyebrow', 'Every Kind of Space')) ?></div>
            <h2 class="ps-h-lg"><?= esc($set('home.types_title', 'Trusted in Offices, Homes & Rentals')) ?></h2>
        </div>
        <div class="ps-types" data-reveal-group>
            <?php foreach ($propertyTypes as $t): ?>
                <div class="ps-type">
                    <img src="<?= esc($t['img']) ?>" alt="<?= esc($t['label']) ?>">
                    <span class="ps-type-label"><?= esc($t['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════ WHY US (dark) ═══════════ -->
<section class="ps-section is-dark">
    <div class="ps-shell ps-why">
        <div data-reveal>
            <div class="ps-eyebrow on-dark"><?= esc($set('home.why_eyebrow', 'Why Choose Us')) ?></div>
            <h2 class="ps-h-lg"><?= esc($set('home.why_title', 'Clean Spaces. Better Places.')) ?></h2>
            <ul class="ps-why-list">
                <li>
                    <span class="ps-why-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
                    <div><h4>Trusted &amp; Reliable</h4><p>Dependable, on-time service for homes, offices and rentals — the kind of consistency you can plan around.</p></div>
                </li>
                <li>
                    <span class="ps-why-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 15 9l7 .8-5.3 4.7L18 22l-6-3.4L6 22l1.3-7.5L2 9.8 9 9Z"/></svg></span>
                    <div><h4>Attention to Detail</h4><p>We clean the places most services skip — baseboards, vents, and the awkward corners that make a space feel truly done.</p></div>
                </li>
                <li>
                    <span class="ps-why-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10Z"/><path d="M2 21c0-3 1.9-5.4 5.1-6"/></svg></span>
                    <div><h4>Eco-Friendly &amp; Guaranteed</h4><p>Eco-friendly products that are safe for your space, and a satisfaction guarantee — if it's missed, we come back to put it right.</p></div>
                </li>
            </ul>
        </div>
        <div class="ps-stats" data-reveal-group>
            <?php foreach ($stats as $st): $isNum = is_numeric(rtrim($st['n'], '%')); ?>
                <div class="ps-stat">
                    <?php if ($isNum): ?>
                        <b data-count="<?= esc(rtrim($st['n'], '%'), 'attr') ?>" data-suffix="<?= (str_ends_with($st['n'], '%') ? '%' : '') ?>"><?= esc($st['n']) ?></b>
                    <?php else: ?>
                        <b><?= esc($st['n']) ?></b>
                    <?php endif; ?>
                    <span><?= esc($st['l']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════ TESTIMONIALS ═══════════ -->
<section class="ps-section">
    <div class="ps-shell">
        <div class="ps-section-head is-center" data-reveal>
            <div class="ps-eyebrow is-center"><?= esc($set('home.testimonials_eyebrow', 'Love From Clients')) ?></div>
            <h2 class="ps-h-lg"><?= esc($set('home.testimonials_title', 'What Our Clients Say')) ?></h2>
        </div>
        <div class="ps-tst-grid" data-reveal-group>
            <?php foreach ($reviewCards as $r): ?>
                <div class="ps-tst">
                    <div class="ps-tst-stars" aria-label="<?= esc($r['rating']) ?> out of 5"><?= str_repeat('★', max(1, min(5, $r['rating']))) ?></div>
                    <p class="ps-tst-quote"><?= esc($r['quote']) ?></p>
                    <div class="ps-tst-who">
                        <div class="ps-tst-avatar" aria-hidden="true"><?= esc(mb_substr(trim($r['name']) ?: 'P', 0, 1)) ?></div>
                        <div>
                            <div class="ps-tst-name"><?= esc($r['name']) ?></div>
                            <div class="ps-tst-role"><?= esc($r['role']) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════ PROUDLY SERVING ═══════════ -->
<section class="ps-section is-mist">
    <div class="ps-shell ps-serving" data-reveal>
        <div class="ps-serving-head">
            <div class="ps-eyebrow"><?= esc($set('home.serving_eyebrow', 'Proudly Serving')) ?></div>
            <h2 class="ps-h-lg"><?= esc($set('home.serving_title', 'Toronto & the GTA')) ?>
                <svg class="ps-serving-pin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            </h2>
        </div>
        <div class="ps-serving-areas">
            <?php foreach ($areas as $a): ?><span><?= esc($a) ?></span><?php endforeach; ?>
            <span class="ps-serving-more">&amp; Surrounding Areas</span>
        </div>
    </div>
</section>

<!-- ═══════════ CTA ═══════════ -->
<section class="ps-cta">
    <div class="ps-cta-bg" aria-hidden="true"><img src="<?= base_url('assets/images/closing-background.jpg') ?>" alt=""></div>
    <div class="ps-cta-inner">
        <div data-reveal>
            <div class="ps-eyebrow on-dark"><?= esc($set('home.cta_eyebrow', 'Free Quote Today!')) ?></div>
            <h2><?= esc($set('home.cta_title', 'Clean Spaces. Better Places.')) ?></h2>
            <p><?= esc($set('home.cta_copy', 'Call or text for a free, no-pressure quote — professional cleaning you can trust, quality you can see.')) ?></p>
        </div>
        <div class="ps-cta-actions is-end" data-reveal>
            <a class="ps-btn ps-btn-cyan" href="<?= site_url('quote') ?>">Request My Free Quote <?= $arrow ?></a>
            <a class="ps-cta-phone" href="tel:<?= esc($phoneTel) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span><small>Call or Text</small><b><?= esc($phoneDisplay) ?></b></span>
            </a>
        </div>
    </div>
</section>

<!-- ═══════════ SLOGAN BAND ═══════════ -->
<section class="ps-slogan-band" aria-label="Slogan">
    <div class="ps-shell ps-slogan-inner">
        <span class="ps-slogan-spark" aria-hidden="true">✦ ✦</span>
        <span class="ps-slogan-text"><?= esc($set('home.slogan', 'Precision in Every Clean. Sparkle in Every Space.')) ?></span>
        <span class="ps-slogan-spark" aria-hidden="true">✦ ✦</span>
    </div>
</section>

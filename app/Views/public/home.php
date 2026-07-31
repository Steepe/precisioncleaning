<?php
/** @var array $services */
/** @var array $testimonials */

$phoneDisplay = cms_setting('contact.phone', '437-448-6479');
$phoneTel     = cms_setting('contact.phone_tel', '+1' . preg_replace('/\D+/', '', $phoneDisplay));

$arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';

$slugImage = static function (string $slug): string {
    $known = ['residential-cleaning', 'commercial-cleaning', 'airbnb-cleaning', 'post-construction-cleaning', 'window-cleaning', 'floor-care', 'recurring-cleaning', 'deep-cleaning', 'move-in-move-out-cleaning'];
    $file = in_array($slug, $known, true) ? $slug : 'residential-cleaning';
    return base_url('assets/images/' . $file . '.jpg');
};
$serviceCards = ! empty($services)
    ? array_map(static fn ($s) => [
        'title' => $s['title'],
        'url'   => site_url('services/' . $s['slug']),
        'img'   => ! empty($s['image_id']) ? cms_media_url((int) $s['image_id']) : $slugImage($s['slug'] ?? ''),
        'blurb' => cms_excerpt($s['summary'] ?? $s['body'] ?? '', 120),
    ], $services)
    : [
        ['title' => 'Residential Cleaning', 'url' => site_url('services/residential-cleaning'), 'img' => base_url('assets/images/residential-cleaning.jpg'), 'blurb' => 'Regular upkeep, deep cleans, and move-in / move-out service for homes, apartments, and condominiums.'],
        ['title' => 'Commercial Cleaning', 'url' => site_url('services/commercial-cleaning'), 'img' => base_url('assets/images/commercial-cleaning.jpg'), 'blurb' => 'Offices, retail spaces, and shared workspaces — scheduled around your operating hours.'],
        ['title' => 'Airbnb & Rentals', 'url' => site_url('services/airbnb-cleaning'), 'img' => base_url('assets/images/airbnb-cleaning.jpg'), 'blurb' => 'Dependable turnover cleaning that prepares short-term rentals for the next guest, on your timing.'],
        ['title' => 'Post-Construction', 'url' => site_url('services/post-construction-cleaning'), 'img' => base_url('assets/images/post-construction-cleaning.jpg'), 'blurb' => 'Dust, debris, and detail cleanup that makes a newly finished or renovated space move-in ready.'],
        ['title' => 'Window Cleaning', 'url' => site_url('services/window-cleaning'), 'img' => base_url('assets/images/window-cleaning.jpg'), 'blurb' => 'Streak-free interior and accessible exterior glass for a brighter, sharper-looking space.'],
        ['title' => 'Floor Care', 'url' => site_url('services/floor-care'), 'img' => base_url('assets/images/floor-care.jpg'), 'blurb' => 'Vacuuming, mopping, and finish care that keeps hard floors and carpets looking their best.'],
    ];

$reviewCards = ! empty($testimonials)
    ? array_map(static fn ($t) => [
        'quote'  => cms_excerpt($t['quote'] ?? '', 260),
        'name'   => $t['customer_name'] ?? '',
        'role'   => $t['company_name'] ?? '',
        'rating' => (int) ($t['rating'] ?? 5),
    ], $testimonials)
    : [
        ['quote' => 'They cleaned the places most services skip — baseboards, vents, the awkward corners. The scope was in writing before they started and the result was spotless.', 'name' => 'Marcus D.', 'role' => 'Condo Owner, Toronto', 'rating' => 5],
        ['quote' => 'Reliable turnover cleaning for our rental. They work to our check-in schedule and the place is guest-ready every single time.', 'name' => 'Priya S.', 'role' => 'Short-Term Rental Host, North York', 'rating' => 5],
        ['quote' => 'Our office has never looked better. Clear communication, consistent standard, and they schedule around our hours without any fuss.', 'name' => 'Janelle K.', 'role' => 'Office Manager, Mississauga', 'rating' => 5],
        ['quote' => 'Something was missed on the first visit, I mentioned it, and they came straight back to make it right. That kind of accountability is rare.', 'name' => 'Robert A.', 'role' => 'Homeowner, Scarborough', 'rating' => 5],
    ];
$reviewCards = array_slice($reviewCards, 0, 4);

$stats = [
    ['n' => 6,   'suffix' => '',  'l' => 'Service Regions'],
    ['n' => 6,   'suffix' => '',  'l' => 'Core Services'],
    ['n' => 7,   'suffix' => '',  'l' => 'Days Flexible Scheduling'],
    ['n' => 100, 'suffix' => '%', 'l' => 'Satisfaction Focused'],
];

?>
<!-- ═══════════ HERO ═══════════ -->
<section class="ps-hero">
    <div class="ps-hero-bg" aria-hidden="true"><img src="<?= base_url('assets/images/hero-bg-dark.jpg') ?>" alt=""></div>
    <div class="ps-hero-grid" aria-hidden="true"></div>
    <div class="ps-hero-accent" aria-hidden="true"></div>
    <div class="ps-hero-inner">
        <div class="ps-hero-copywrap">
            <div class="ps-hero-eyebrow">Professional Cleaning · Toronto &amp; the GTA</div>
            <h1 class="ps-h-xl">A Cleaner Space,<br>Handled With <span class="ps-accent on-dark">Precision</span></h1>
            <p class="ps-hero-copy">
                Reliable residential, commercial, and short-term rental cleaning — delivered with careful attention to every detail, from the first quote to the final finish.
            </p>
            <div class="ps-hero-cta">
                <a class="ps-btn ps-btn-cyan" href="<?= site_url('quote') ?>">Get a Free Quote <?= $arrow ?></a>
                <a class="ps-btn ps-btn-ghost-light" href="#services">Explore Our Services</a>
            </div>
        </div>
        <div class="ps-hero-card">
            <div class="ps-hero-card-ico">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <div>
                <div class="ps-hero-card-stars" aria-hidden="true">★★★★★</div>
                <b>Trusted across the GTA</b>
                <span>Homes, offices &amp; rentals</span>
            </div>
        </div>
        <a class="ps-hero-cue" href="#services" aria-label="Scroll to content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
        </a>
    </div>
    <div class="ps-hero-strip">
        <div class="ps-hero-strip-inner" data-reveal-group>
            <div class="ps-hero-feat">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <div><b>Reliable Service</b><span>Show-up you can count on</span></div>
            </div>
            <div class="ps-hero-feat">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <div><b>Attention to Detail</b><span>The spots others skip</span></div>
            </div>
            <div class="ps-hero-feat">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v4l3 2"/><circle cx="12" cy="12" r="10"/></svg>
                <div><b>Free Quotes</b><span>Clear, no-pressure scope</span></div>
            </div>
            <div class="ps-hero-feat">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2 3 5 5 1-3.5 3.5.8 5.5L12 14.8 6.7 17l.8-5.5L4 8l5-1Z"/></svg>
                <div><b>Satisfaction Focused</b><span>We stand behind the work</span></div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════ ABOUT / EXPERIENCE ═══════════ -->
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
            <div class="ps-eyebrow">About Precision Sparkle</div>
            <h2 class="ps-h-lg">Care You Can See<br>In Every Detail</h2>
            <p class="ps-lead ps-about-copy">
                Precision Sparkle provides professional cleaning for homes, workplaces, and rental properties across Toronto and the GTA. We build long-term relationships on dependable communication, respect for your space, and a genuine eye for detail.
            </p>
            <ul class="ps-checklist">
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> Detail-obsessed cleaning</li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> Scope agreed in writing</li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> Consistent standard, every visit</li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> We come back to make it right</li>
            </ul>
            <a class="ps-btn ps-btn-primary" href="<?= site_url('about') ?>">More About Our Approach <?= $arrow ?></a>
        </div>
    </div>
</section>

<!-- ═══════════ SERVICES ═══════════ -->
<section id="services" class="ps-section is-mist">
    <div class="ps-shell">
        <div class="ps-section-head is-center" data-reveal>
            <div class="ps-eyebrow is-center">Our Services</div>
            <h2 class="ps-h-lg">The Services We Provide</h2>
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

<!-- ═══════════ WHY US + STATS (dark) ═══════════ -->
<section class="ps-section is-dark">
    <div class="ps-shell ps-why">
        <div data-reveal>
            <div class="ps-eyebrow on-dark">Why Choose Us</div>
            <h2 class="ps-h-lg">Built On Trust,<br>Finished With Care</h2>
            <ul class="ps-why-list">
                <li>
                    <span class="ps-why-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></span>
                    <div><h4>Detail Obsessed</h4><p>We clean the places most services skip — baseboards, vents, and the awkward corners that make a space feel truly done.</p></div>
                </li>
                <li>
                    <span class="ps-why-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v12H5.2L4 18z"/></svg></span>
                    <div><h4>Clear Communication</h4><p>Scope in writing before we start, and a quick note if anything changes on the day. No surprises.</p></div>
                </li>
                <li>
                    <span class="ps-why-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg></span>
                    <div><h4>We Stand Behind It</h4><p>If something's missed, tell us and we'll come back to put it right — the same careful standard every visit.</p></div>
                </li>
            </ul>
        </div>
        <div class="ps-stats" data-reveal-group>
            <?php foreach ($stats as $st): ?>
                <div class="ps-stat">
                    <b data-count="<?= esc($st['n'], 'attr') ?>" data-suffix="<?= esc($st['suffix'], 'attr') ?>"><?= esc($st['n'] . $st['suffix']) ?></b>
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
            <div class="ps-eyebrow is-center">Love From Clients</div>
            <h2 class="ps-h-lg">What Our Clients Say</h2>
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

<!-- ═══════════ CTA ═══════════ -->
<section class="ps-cta">
    <div class="ps-cta-bg" aria-hidden="true"><img src="<?= base_url('assets/images/closing-background.jpg') ?>" alt=""></div>
    <div class="ps-cta-inner">
        <div data-reveal>
            <div class="ps-eyebrow on-dark">Ready When You Are</div>
            <h2>Ready For A Space That Feels Properly Clean?</h2>
            <p>Tell us about your home, workplace, or rental property and receive a personalised, no-pressure cleaning quote — usually within a day.</p>
        </div>
        <div class="ps-cta-actions is-end" data-reveal>
            <a class="ps-btn ps-btn-cyan" href="<?= site_url('quote') ?>">Request My Free Quote <?= $arrow ?></a>
            <a class="ps-cta-phone" href="tel:<?= esc($phoneTel) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span><small>Call us today</small><b><?= esc($phoneDisplay) ?></b></span>
            </a>
        </div>
    </div>
</section>

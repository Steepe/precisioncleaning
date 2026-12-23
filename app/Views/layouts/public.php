<?php

/** @var string $content */

$phoneDisplay = cms_setting('contact.phone', '437-448-6479');
$phoneTel     = cms_setting('contact.phone_tel', '+1' . preg_replace('/\D+/', '', $phoneDisplay));
$emailAddress = cms_setting('contact.email', 'info@precisionsparklecleaning.ca');
$logoUrl      = base_url('uploads/precision-logo.jpg');

$currentPath = trim(uri_string(), '/');
$navLinks = ! empty($primaryNav)
    ? array_map(static fn ($i) => ['label' => $i['label'], 'url' => $i['url'] ?? '#'], $primaryNav)
    : [
        ['label' => 'Home', 'url' => site_url('/')],
        ['label' => 'About', 'url' => site_url('about')],
        ['label' => 'Services', 'url' => site_url('services')],
        ['label' => 'Service Areas', 'url' => site_url('service-areas')],
        ['label' => 'FAQs', 'url' => site_url('faqs')],
        ['label' => 'Contact', 'url' => site_url('contact')],
    ];
$isActive = static function (string $url) use ($currentPath): bool {
    $target = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');
    return $target === $currentPath;
};

$social = [
    ['label' => 'Facebook', 'url' => cms_setting('social.facebook', '#'), 'path' => 'M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z'],
    ['label' => 'Instagram', 'url' => cms_setting('social.instagram', '#'), 'path' => 'M12 2.2c3.2 0 3.6 0 4.9.07 3.3.15 4.8 1.7 4.95 4.95.06 1.3.07 1.7.07 4.9s0 3.6-.07 4.9c-.15 3.25-1.65 4.8-4.95 4.95-1.3.06-1.7.07-4.9.07s-3.6 0-4.9-.07c-3.3-.15-4.8-1.7-4.95-4.95C2.09 15.6 2.08 15.2 2.08 12s0-3.6.07-4.9C2.3 3.85 3.8 2.3 7.1 2.15 8.4 2.1 8.8 2.2 12 2.2m0 3.05a6.75 6.75 0 1 0 0 13.5 6.75 6.75 0 0 0 0-13.5m0 11.13a4.38 4.38 0 1 1 0-8.76 4.38 4.38 0 0 1 0 8.76M18.9 4.6a1.58 1.58 0 1 0 0 3.15 1.58 1.58 0 0 0 0-3.15'],
    ['label' => 'LinkedIn', 'url' => cms_setting('social.linkedin', '#'), 'path' => 'M6.94 5A1.94 1.94 0 1 1 3.06 5a1.94 1.94 0 0 1 3.88 0M3.3 8.5h3.4V21H3.3zM9.3 8.5h3.25v1.7h.05c.45-.85 1.55-1.75 3.2-1.75 3.4 0 4.05 2.25 4.05 5.15V21h-3.4v-5.55c0-1.32 0-3.02-1.85-3.02s-2.1 1.44-2.1 2.92V21H9.3z'],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? $siteName) ?></title>
    <meta name="description" content="<?= esc($seoDescription ?? cms_setting('seo.description', 'Professional residential, commercial, and short-term rental cleaning across Toronto and the GTA.')) ?>">
    <meta name="robots" content="<?= esc($seoRobots ?? cms_setting('seo.robots', 'index,follow')) ?>">
<?php
    $asset = static function (string $path): string {
        $full = FCPATH . $path;
        $ver = is_file($full) ? filemtime($full) : null;
        return base_url($path) . ($ver ? '?v=' . $ver : '');
    };
?>
    <link rel="stylesheet" href="<?= $asset('assets/css/site.css') ?>">
    <link rel="stylesheet" href="<?= $asset('assets/css/precision.css') ?>">
    <script defer src="<?= $asset('assets/js/site.js') ?>"></script>
</head>
<body class="ps-page">
    <a class="skip-link" href="#main-content">Skip to content</a>

    <!-- Top bar -->
    <div class="ps-topbar">
        <div class="ps-topbar-inner">
            <div class="ps-topbar-meta">
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    Serving Toronto &amp; the GTA
                </span>
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <a href="tel:<?= esc($phoneTel) ?>"><?= esc($phoneDisplay) ?></a>
                </span>
                <span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="m4 6 8 6 8-6"/></svg>
                    <a href="mailto:<?= esc($emailAddress) ?>"><?= esc($emailAddress) ?></a>
                </span>
            </div>
            <div class="ps-topbar-social">
                <?php foreach ($social as $s): ?>
                    <a class="ps-social-ico" href="<?= esc($s['url']) ?>" aria-label="<?= esc($s['label']) ?>" rel="noopener">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="<?= esc($s['path'], 'attr') ?>"/></svg>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="ps-header">
        <div class="ps-header-inner">
            <a class="ps-logo" href="<?= site_url('/') ?>" aria-label="<?= esc($siteName) ?>">
                <img src="<?= esc($logoUrl) ?>" alt="<?= esc($siteName) ?>">
            </a>
            <nav class="ps-nav" aria-label="Primary">
                <?php foreach ($navLinks as $link): ?>
                    <a href="<?= esc($link['url']) ?>"<?= $isActive($link['url']) ? ' class="is-current"' : '' ?>><?= esc($link['label']) ?></a>
                <?php endforeach; ?>
            </nav>
            <div class="ps-header-actions">
                <a class="ps-btn ps-btn-primary" href="<?= site_url('quote') ?>">Get a Free Quote</a>
                <button class="ps-nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="ps-mobile-nav" data-nav-toggle>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg>
                </button>
            </div>
        </div>
        <div class="ps-mobile-nav" id="ps-mobile-nav" data-nav>
            <div class="ps-mobile-nav-inner">
                <?php foreach ($navLinks as $link): ?>
                    <a href="<?= esc($link['url']) ?>"><?= esc($link['label']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <main id="main-content">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="ps-shell flash flash-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="ps-shell flash flash-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="ps-shell flash flash-error">
                <?= esc(implode(' ', (array) session()->getFlashdata('errors'))) ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="ps-footer">
        <div class="ps-footer-grid">
            <div class="ps-footer-brand">
                <img src="<?= esc($logoUrl) ?>" alt="<?= esc($siteName) ?>">
                <p class="ps-footer-slogan"><?= str_replace('Sparkle', '<span>Sparkle</span>', esc(cms_setting('home.slogan', 'Precision in Every Clean. Sparkle in Every Space.'))) ?></p>
                <p><?= esc(cms_setting('site.footer_tagline', 'Professional residential, commercial, and short-term rental cleaning across Toronto and the Greater Toronto Area.')) ?></p>
                <div class="ps-footer-social">
                    <?php foreach ($social as $s): ?>
                        <a class="ps-social-ico" href="<?= esc($s['url']) ?>" aria-label="<?= esc($s['label']) ?>" rel="noopener">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="<?= esc($s['path'], 'attr') ?>"/></svg>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div>
                <h4>Services</h4>
                <div class="ps-footer-links">
                    <a href="<?= site_url('services/residential-cleaning') ?>">Residential Cleaning</a>
                    <a href="<?= site_url('services/commercial-cleaning') ?>">Commercial Cleaning</a>
                    <a href="<?= site_url('services/airbnb-cleaning') ?>">Airbnb Cleaning</a>
                    <a href="<?= site_url('services/post-construction-cleaning') ?>">Post-Construction</a>
                    <a href="<?= site_url('services/window-cleaning') ?>">Window Cleaning</a>
                    <a href="<?= site_url('services/floor-care') ?>">Floor Care</a>
                </div>
            </div>
            <div>
                <h4>Company</h4>
                <div class="ps-footer-links">
                    <?php if (! empty($footerNav)): ?>
                        <?php foreach ($footerNav as $item): ?>
                            <a href="<?= esc($item['url'] ?? '#') ?>"><?= esc($item['label']) ?></a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <a href="<?= site_url('about') ?>">About Us</a>
                        <a href="<?= site_url('service-areas') ?>">Service Areas</a>
                        <a href="<?= site_url('faqs') ?>">FAQs</a>
                        <a href="<?= site_url('contact') ?>">Contact</a>
                        <a href="<?= site_url('quote') ?>">Get a Quote</a>
                    <?php endif; ?>
                </div>
            </div>
            <div>
                <h4>Get in Touch</h4>
                <div class="ps-footer-contact">
                    <div>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span><?= nl2br(esc(cms_setting('contact.address', "5000 Jane Street, Unit 305\nNorth York, Ontario M3N 2W5"))) ?></span>
                    </div>
                    <div>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <a href="tel:<?= esc($phoneTel) ?>"><?= esc($phoneDisplay) ?></a>
                    </div>
                    <div>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="m4 6 8 6 8-6"/></svg>
                        <a href="mailto:<?= esc($emailAddress) ?>"><?= esc($emailAddress) ?></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="ps-footer-bottom">
            <div class="ps-footer-bottom-inner">
                <div>© <?= date('Y') ?> <?= esc($siteName) ?>. All rights reserved.</div>
                <div>
                    <a href="<?= site_url('privacy-policy') ?>">Privacy Policy</a> ·
                    <a href="<?= site_url('terms') ?>">Terms</a> ·
                    <a href="<?= site_url('accessibility') ?>">Accessibility</a>
                </div>
            </div>
        </div>
    </footer>

    <button class="ps-to-top" type="button" aria-label="Back to top" data-to-top>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
    </button>
</body>
</html>

<?php /** @var array $faqs */ ?>
<section class="section hero hero-page">
    <div class="container hero-page-grid">
        <div>
            <p class="eyebrow">Helpful answers</p>
            <h1>Good questions lead to better cleans.</h1>
            <p class="lead">Find clear answers about our services, scheduling, and what to expect before the team arrives.</p>
        </div>
        <figure class="hero-page-visual">
            <img src="<?= base_url('assets/images/deep-cleaning.jpg') ?>" alt="Professional cleaning details in a bright interior" fetchpriority="high">
        </figure>
    </div>
</section>

<section class="section">
    <div class="container faq-layout">
        <div>
            <div class="page-section-intro">
                <p class="eyebrow">Before you book</p>
                <h2>Everything you need to feel prepared.</h2>
                <p>Still unsure about the right service or timing? Send us a note and we will help you choose the best next step.</p>
            </div>
            <div class="stack">
                <?php foreach ($faqs as $faq): ?>
                    <details class="faq">
                        <summary><?= esc($faq['question']) ?></summary>
                        <div class="prose">
                            <?= $faq['answer'] ? service('richTextSanitizer')->sanitize((string) $faq['answer']) : '' ?>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
        <aside class="form-aside card faq-aside">
            <p class="card-kicker">Need a quick answer?</p>
            <h2>Talk to Precision Sparkle.</h2>
            <p>We can confirm availability, recommend a service, and help you describe the space before you request a quote.</p>
            <a class="button button-primary" href="<?= site_url('contact') ?>">Contact the team</a>
            <a class="button button-secondary" href="<?= site_url('quote') ?>">Request a quote</a>
        </aside>
    </div>
</section>

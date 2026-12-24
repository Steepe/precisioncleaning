<section class="section hero hero-page">
    <div class="container hero-page-grid">
        <div>
            <p class="eyebrow">Contact the team</p>
            <h1>Let’s make your next clean easy.</h1>
            <p class="lead">Tell us a little about your space, and we’ll help you find the right service and next step.</p>
        </div>
        <figure class="hero-page-visual">
            <img src="<?= base_url('assets/images/about-precision.jpg') ?>" alt="Precision Sparkle cleaning team at work" fetchpriority="high">
        </figure>
    </div>
</section>

<section class="section">
    <div class="container form-grid">
        <form class="form-panel" method="post" action="<?= site_url('contact') ?>">
            <div class="form-heading">
                <p class="eyebrow">Send an enquiry</p>
                <h2>What can we help with?</h2>
                <p>Share the basics and our team will follow up with a clear response.</p>
            </div>
            <?= csrf_field() ?>
            <div class="field-grid">
                <label>
                    Name
                    <input type="text" name="name" value="<?= esc(old('name')) ?>" required>
                </label>
                <label>
                    Email
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" required>
                </label>
                <label>
                    Phone
                    <input type="text" name="phone" value="<?= esc(old('phone')) ?>">
                </label>
                <label class="field-wide">
                    Subject
                    <input type="text" name="subject" value="<?= esc(old('subject')) ?>">
                </label>
                <label class="field-wide">
                    Message
                    <textarea name="message" rows="8" required><?= esc(old('message')) ?></textarea>
                </label>
            </div>
            <button class="button button-primary" type="submit">Send enquiry</button>
        </form>
        <?php
            $addr = cms_setting('contact.address', $contactAddress ?? '');
            $tel  = cms_setting('contact.phone_tel', '+1' . preg_replace('/\D+/', '', (string) $contactPhone));
        ?>
        <aside class="form-aside card">
            <p class="card-kicker">Toronto &amp; the GTA</p>
            <h2>Contact details</h2>
            <p><strong><?= esc($siteName) ?></strong></p>
            <?php if (! empty($addr)): ?><p><?= nl2br(esc($addr)) ?></p><?php endif; ?>
            <p>
                <strong>Tel:</strong> <a href="tel:<?= esc($tel) ?>"><?= esc($contactPhone) ?></a><br>
                <strong>Email:</strong> <a href="mailto:<?= esc($contactEmail) ?>"><?= esc($contactEmail) ?></a>
            </p>
            <?php if (! empty($businessHours)): ?>
                <p><strong>Hours:</strong> <?= esc($businessHours) ?></p>
            <?php endif; ?>
            <div class="aside-rule"></div>
            <p class="aside-note">For the fastest estimate, include the property type, approximate size, and the service you have in mind.</p>
        </aside>
    </div>
</section>

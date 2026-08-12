<section class="section hero hero-page">
    <div class="container">
        <p class="eyebrow">Contact</p>
        <h1>Reach the team directly.</h1>
        <p class="lead">Send an enquiry and we’ll respond as soon as possible.</p>
    </div>
</section>

<section class="section">
    <div class="container form-grid">
        <form class="form-panel" method="post" action="<?= site_url('contact') ?>">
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
        </aside>
    </div>
</section>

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
        <aside class="form-aside card">
            <h2>Contact details</h2>
            <p><?= esc($contactEmail) ?></p>
            <p><?= esc($contactPhone) ?></p>
            <p><?= esc($contactAddress) ?></p>
            <p><?= esc($businessHours) ?></p>
        </aside>
    </div>
</section>

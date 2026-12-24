<?php /** @var array $services */ ?>
<section class="section hero hero-page">
    <div class="container hero-page-grid">
        <div>
            <p class="eyebrow">Free quote</p>
            <h1>Let’s get your space ready.</h1>
            <p class="lead">Tell us what needs attention, where you are located, and when you would like service. We’ll come back with a clear next step.</p>
        </div>
        <figure class="hero-page-visual">
            <img src="<?= base_url('assets/images/airbnb-cleaning.jpg') ?>" alt="Freshly prepared short-term rental interior" fetchpriority="high">
        </figure>
    </div>
</section>

<section class="section">
    <div class="container form-grid">
        <form class="form-panel" method="post" action="<?= site_url('quote') ?>">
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
                <label>
                    Postcode
                    <input type="text" name="postcode" value="<?= esc(old('postcode')) ?>">
                </label>
                <label>
                    Service
                    <select name="service_id">
                        <option value="">Choose a service</option>
                        <?php foreach ($services as $service): ?>
                            <option value="<?= esc($service['id']) ?>" <?= old('service_id') == $service['id'] ? 'selected' : '' ?>>
                                <?= esc($service['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Preferred date
                    <input type="date" name="preferred_date" value="<?= esc(old('preferred_date')) ?>">
                </label>
                <label class="field-wide">
                    Property type
                    <input type="text" name="property_type" value="<?= esc(old('property_type')) ?>">
                </label>
                <label class="field-wide">
                    Message
                    <textarea name="message" rows="6"><?= esc(old('message')) ?></textarea>
                </label>
            </div>
            <button class="button button-primary" type="submit">Send request</button>
        </form>
        <aside class="form-aside card">
            <p class="card-kicker">A simple process</p>
            <h2>What happens next</h2>
            <ul class="check-list">
                <li>We review your space and service needs</li>
                <li>We confirm the scope and availability</li>
                <li>We reply with a clear estimate</li>
            </ul>
            <div class="aside-rule"></div>
            <p class="aside-note">Helpful details include the property type, approximate size, preferred date, and any priority areas.</p>
        </aside>
    </div>
</section>

<section class="section section-muted quote-notes">
    <div class="container quote-notes-grid">
        <div>
            <p class="eyebrow">Built around your space</p>
            <h2>One clean can make the whole place feel different.</h2>
        </div>
        <p>Whether you are preparing a home, office, rental, or newly finished space, Precision Sparkle brings careful detail and dependable scheduling to the job.</p>
    </div>
</section>

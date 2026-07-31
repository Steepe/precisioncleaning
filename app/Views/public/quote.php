<?php /** @var array $services */ ?>
<section class="section hero hero-page">
    <div class="container">
        <p class="eyebrow">Quote Request</p>
        <h1>Tell us what you need cleaned.</h1>
        <p class="lead">We will respond with a clear, structured quote.</p>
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
            <h2>What happens next</h2>
            <ul class="check-list">
                <li>We review the details</li>
                <li>We confirm the scope</li>
                <li>We reply with a clear estimate</li>
            </ul>
        </aside>
    </div>
</section>

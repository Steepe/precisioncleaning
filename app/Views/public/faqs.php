<?php /** @var array $faqs */ ?>
<section class="section hero hero-page">
    <div class="container">
        <p class="eyebrow">FAQs</p>
        <h1>Answers to common customer questions.</h1>
    </div>
</section>

<section class="section">
    <div class="container stack">
        <?php foreach ($faqs as $faq): ?>
            <details class="faq">
                <summary><?= esc($faq['question']) ?></summary>
                <div class="prose">
                    <?= $faq['answer'] ? service('richTextSanitizer')->sanitize((string) $faq['answer']) : '' ?>
                </div>
            </details>
        <?php endforeach; ?>
    </div>
</section>

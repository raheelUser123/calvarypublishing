<?php
$page = [
    'title'       => 'Get a Free Book Publishing Quote | Calvary Publishers',
    'description' => 'Request a free, no-obligation quote for ghostwriting, editing, cover design, publishing or book marketing. Get a custom plan and exact pricing for your book within one business day.',
    'keywords'    => 'book publishing quote, self publishing cost, ghostwriting quote, book editing quote, publish my book, free publishing consultation',
    'breadcrumbs' => ['Get a Quote' => '/get-a-quote'],
];
require BASE_PATH . '/includes/header.php';
component('page-hero', ['title' => 'Get a Free <span>Quote</span>', 'eyebrow' => 'No payment needed', 'text' => 'Tell us about your book and we will send you a custom plan with exact pricing — usually within one business day.', 'crumbs' => ['Get a Quote' => '/get-a-quote']]);
?>
<section class="section quote-page">
    <div class="container quote-page__inner" id="form">
        <div class="card-form">
            <?php component('lead-form', [
                'form_type' => 'quote', 'id_prefix' => 'gq',
                'selected'  => array_key_exists($_GET['service'] ?? '', service_options()) ? $_GET['service'] : '',
                'title'     => 'Request Your <span>Custom Quote</span>',
                'button'    => 'Get My Free Quote',
            ]); ?>
        </div>
        <aside class="quote-page__aside">
            <h2>What happens next?</h2>
            <ol class="quote-steps">
                <li><span>1</span><div><strong>We review your request</strong><p>A publishing consultant reads your details and any notes about your book.</p></div></li>
                <li><span>2</span><div><strong>Free consultation call</strong><p>We talk through your goals, timeline and the services your book needs.</p></div></li>
                <li><span>3</span><div><strong>Your custom quote</strong><p>You receive a clear, itemized proposal — no hidden fees, no obligation.</p></div></li>
                <li><span>4</span><div><strong>We start when you're ready</strong><p>Approve the plan and your dedicated project manager gets started.</p></div></li>
            </ol>
            <div class="quote-page__call">
                <?= icon('phone') ?>
                <div><small>Prefer to talk now?</small><a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a></div>
            </div>
            <ul class="checklist">
                <li><?= icon('check') ?> 100% free, no-obligation quote</li>
                <li><?= icon('check') ?> You keep 100% of your rights &amp; royalties</li>
                <li><?= icon('check') ?> Your manuscript stays confidential</li>
            </ul>
        </aside>
    </div>
</section>
<?php
component('packages');
component('faq');
require BASE_PATH . '/includes/footer.php';

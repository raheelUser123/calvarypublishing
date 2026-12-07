</main>

<?php
$groups = service_groups();
$socialLinks = config('social') ?: [];
?>
<footer class="footer">
    <div class="footer__card">
        <div class="footer__feature">
            <div>
                <h2>Ready to publish your book?</h2>
                <button type="button" class="btn footer__quote" data-open-modal>Get a Free Quote <?= icon('arrow', 'icon icon--xs') ?></button>
            </div>
            <div class="footer__benefits">
                <div class="footer__badge">
                    <span class="footer__badge-icon"><?= icon('check') ?></span>
                    <p><strong>Free consultation</strong><small>No-obligation quote for every project</small></p>
                </div>
                <div class="footer__badge">
                    <span class="footer__badge-icon"><?= icon('shield') ?></span>
                    <p><strong>Your rights, protected</strong><small>Keep 100% of your rights &amp; royalties</small></p>
                </div>
            </div>
        </div>
        <div class="footer__grid">
            <div class="footer__brand">
                <a href="/" aria-label="<?= e(config('name')) ?> home"><img src="/assets/img/logo-white.png" alt="<?= e(config('name')) ?>" width="400" height="153" loading="lazy"></a>
                <p class="footer__tagline"><?= e(config('tagline')) ?></p>
                <?php if ($socialLinks): ?>
                    <ul class="social" aria-label="Social media">
                        <?php foreach ($socialLinks as $net => $link): ?>
                            <li><a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($net)) ?>"><?= icon($net) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            <div>
                <h3 class="footer__title">Publish Your Book</h3>
                <ul class="footer__links">
                    <?php foreach ($groups['publish']['items'] as $navSlug => $s): ?><li><a href="/<?= e($navSlug) ?>"><?= e($s['name']) ?></a></li><?php endforeach; ?>
                </ul>
            </div>
            <div>
                <h3 class="footer__title">Launch &amp; Grow</h3>
                <ul class="footer__links">
                    <li><a href="/services">Our Services</a></li>
                    <?php foreach ($groups['grow']['items'] as $navSlug => $s): ?><li><a href="/<?= e($navSlug) ?>"><?= e($s['name']) ?></a></li><?php endforeach; ?>
                    <li><a href="/portfolio">Portfolio</a></li>
                    <li><a href="/bookstore">Bookstore</a></li>
                </ul>
            </div>
            <div>
                <h3 class="footer__title">Company</h3>
                <ul class="footer__links">
                    <li><a href="/about-us">About us</a></li>
                    <li><a href="/blog">Blogs</a></li>
                    <li><a href="/faq">FAQs</a></li>
                    <li><a href="/contact-us">Contact Us</a></li>
                    <li><a href="/get-a-quote">Get a Quote</a></li>
                </ul>
            </div>
            <div class="footer__contact">
                <h3 class="footer__title">Get in Touch</h3>
                <p><?= icon('mail') ?><a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a></p>
                <p><?= icon('phone') ?><a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a></p>
                <?php if (config('whatsapp')): ?>
                    <p><?= icon('whatsapp') ?><a href="https://wa.me/<?= e(preg_replace('/\D/', '', config('whatsapp'))) ?>" target="_blank" rel="noopener">WhatsApp <?= e(config('whatsapp')) ?></a></p>
                <?php endif; ?>
                <p><?= icon('pin') ?><span><?= e(config('address')) ?></span></p>
                <p><?= icon('clock') ?><span><?= e(config('hours')) ?></span></p>
            </div>
        </div>
        <div class="footer__legal">
            <p>&copy; <?= date('Y') ?> <?= e(config('name')) ?>. All rights reserved.</p>
            <img class="footer__payments" src="/assets/img/payment-cards.png" alt="Visa, Mastercard, Discover, and American Express" width="416" height="64" loading="lazy">
            <ul class="footer__policies" aria-label="Policies">
                <li><a href="/privacy-policy">Privacy Policy</a></li>
                <li><a href="/refund-policy">Refund Policy</a></li>
                <li><a href="/sms-terms">SMS Terms &amp; Conditions</a></li>
                <li><a href="/terms-and-conditions">Terms &amp; Conditions</a></li>
            </ul>
        </div>
    </div>
</footer>

<?php component('lead-modal'); ?>

<div class="floating">
    <?php if (config('whatsapp')): ?>
        <a class="floating__btn floating__btn--wa" href="https://wa.me/<?= e(preg_replace('/\D/', '', config('whatsapp'))) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?= icon('whatsapp') ?></a>
    <?php endif; ?>
    <a class="floating__btn floating__btn--call" href="<?= e(tel_link()) ?>" aria-label="Call us"><?= icon('phone') ?></a>
    <button type="button" class="floating__btn floating__btn--top" id="toTop" aria-label="Back to top"><?= icon('chevron') ?></button>
</div>

<?php if (Recaptcha::enabled()): ?>
    <?php $recaptchaSiteKey = config('recaptcha.site_key'); ?>
    <script id="site-recaptcha" data-site-key="<?= e($recaptchaSiteKey) ?>" data-action="<?= e(Recaptcha::ACTION) ?>"<?php if ($recaptchaSiteKey !== ''): ?> src="https://www.google.com/recaptcha/api.js?render=<?= e(rawurlencode($recaptchaSiteKey)) ?>" defer<?php endif; ?>></script>
<?php endif; ?>
<script src="<?= asset('js/main.js') ?>" defer></script>
<?php if (config('analytics.chat')): ?>
<script src="<?= e(config('analytics.chat')) ?>" async></script>
<?php endif; ?>
</body>
</html>

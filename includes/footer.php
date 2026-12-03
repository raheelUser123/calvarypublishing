</main>

<?php $services = data('services'); ?>
<footer class="footer">
    <div class="footer__cta">
        <div class="container footer__cta-inner">
            <div>
                <p class="eyebrow eyebrow--light">Your story matters</p>
                <h2 class="footer__cta-title">Ready to become a published author?</h2>
            </div>
            <div class="footer__cta-actions">
                <button type="button" class="btn btn--red btn--lg" data-open-modal>Start Your Book Today</button>
                <a href="<?= e(tel_link()) ?>" class="btn btn--ghost btn--lg"><?= icon('phone', 'icon icon--xs') ?> <?= e(config('phone')) ?></a>
            </div>
        </div>
    </div>

    <div class="container footer__grid">
        <div class="footer__brand">
            <a href="/" aria-label="<?= e(config('name')) ?> home"><img src="/assets/img/logo-full-white.png" alt="<?= e(config('name')) ?>" width="520" height="235" loading="lazy"></a>
            <p>A full-service Christian and independent publishing house helping authors write, publish and share books that inspire faith, hope and purpose.</p>
            <?php if (config('social')): ?>
            <ul class="social">
                <?php foreach (config('social') as $net => $link): ?>
                    <li><a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($net)) ?>"><?= icon($net) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>

        <div>
            <h3 class="footer__title">Services</h3>
            <ul class="footer__links">
                <?php foreach (array_slice($services, 0, 7, true) as $navSlug => $s): ?>
                    <li><a href="/<?= e($navSlug) ?>"><?= e($s["name"]) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div>
            <h3 class="footer__title">Company</h3>
            <ul class="footer__links">
                <li><a href="/about-us">About Us</a></li>
                <li><a href="/packages">Packages &amp; Pricing</a></li>
                <li><a href="/portfolio">Portfolio</a></li>
                <li><a href="/blog">Blog</a></li>
                <li><a href="/faq">FAQs</a></li>
                <li><a href="/contact-us">Contact Us</a></li>
                <li><a href="/christian-book-publishing">Christian Publishing</a></li>
                <li><a href="/childrens-book-illustration">Children's Books</a></li>
            </ul>
        </div>

        <div>
            <h3 class="footer__title">Get in Touch</h3>
            <ul class="footer__contact">
                <li><?= icon('phone') ?><a href="<?= e(tel_link()) ?>"><?= e(config('phone')) ?></a></li>
                <li><?= icon('mail') ?><a href="mailto:<?= e(config('email')) ?>"><?= e(config('email')) ?></a></li>
                <li><?= icon('pin') ?><span><?= e(config('address')) ?></span></li>
                <li><?= icon('clock') ?><span><?= e(config('hours')) ?></span></li>
            </ul>
            <form class="newsletter js-form" id="newsletter" action="/submit" method="post" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="form_type" value="newsletter">
                <input type="hidden" name="source_page" value="<?= e(current_path()) ?>">
                <input type="hidden" name="ts" value="<?= time() ?>">
                <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                <label for="nl-email" class="footer__title footer__title--sm">Author tips in your inbox</label>
                <div class="newsletter__row">
                    <input id="nl-email" type="email" name="email" placeholder="Your email address" required>
                    <button type="submit" class="btn btn--red" aria-label="Subscribe"><?= icon('send') ?></button>
                </div>
                <p class="form-msg" role="status"><?= e(flash('newsletter_ok') ?? '') ?></p>
            </form>
        </div>
    </div>

    <div class="footer__bottom">
        <div class="container footer__bottom-inner">
            <p>&copy; <?= date('Y') ?> <?= e(config('name')) ?>. All rights reserved. <span class="footer__tagline"><?= e(config('tagline')) ?></span></p>
            <ul>
                <li><a href="/privacy-policy">Privacy Policy</a></li>
                <li><a href="/terms-and-conditions">Terms &amp; Conditions</a></li>
                <li><a href="/refund-policy">Refund Policy</a></li>
                <li><a href="/sitemap.xml">Sitemap</a></li>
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

<script src="<?= asset('js/main.js') ?>" defer></script>
<?php if (config('analytics.chat')): ?>
<script src="<?= e(config('analytics.chat')) ?>" async></script>
<?php endif; ?>
</body>
</html>

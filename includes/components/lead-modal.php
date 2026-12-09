<div class="modal" id="leadModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle" hidden>
    <div class="modal__overlay" data-close-modal></div>
    <div class="modal__dialog">
        <button type="button" class="modal__close" data-close-modal aria-label="Close"><?= icon('close') ?></button>
        <div class="modal__aside">
            <img src="/assets/img/logo-full-white.webp" alt="" width="520" height="235" loading="lazy">
            <h2 id="modalTitle">Begin your publishing journey</h2>
            <ul class="checklist checklist--light">
                <li><?= icon('check') ?> Free consultation &amp; manuscript review</li>
                <li><?= icon('check') ?> Dedicated project manager</li>
                <li><?= icon('check') ?> Keep 100% rights &amp; royalties</li>
                <li><?= icon('check') ?> Transparent, flat-rate pricing</li>
            </ul>
            <a href="<?= e(tel_link()) ?>" class="modal__phone"><?= icon('phone') ?> <?= e(config('phone')) ?></a>
        </div>
        <div class="modal__body">
            <p class="modal__pkg" data-modal-pkg hidden></p>
            <?php component('lead-form', ['form_type' => 'popup', 'id_prefix' => 'modal', 'compact' => true, 'title' => 'Get a <span>Free Quote</span>', 'subtitle' => 'Fill out the form and a publishing consultant will reach out shortly.', 'button' => 'Request My Free Quote']); ?>
        </div>
    </div>
</div>

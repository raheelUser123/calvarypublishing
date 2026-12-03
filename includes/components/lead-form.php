<?php
/**
 * Lead form.
 * Vars: $form_type (lead|contact|popup|quote), $title, $subtitle, $compact (bool), $button, $id_prefix, $selected
 */
$form_type = $form_type ?? 'lead';
$compact   = $compact ?? false;
$button    = $button ?? 'Get My Free Consultation';
$p         = $id_prefix ?? $form_type;
$selected  = $selected ?? '';
$pkgNames  = array_column(data('packages'), 'name');
$pkgSel    = $old['package'] ?? (in_array($_GET['package'] ?? '', $pkgNames, true) ? $_GET['package'] : '');
$old       = $GLOBALS['__form_old'] ??= (flash('form_old') ?? []);
$error     = $GLOBALS['__form_error'] ??= (flash('form_error') ?? '');
?>
<form class="lead-form js-form<?= $compact ? ' lead-form--compact' : '' ?>" action="/submit" method="post" novalidate>
    <?php if (!empty($title)): ?><p class="lead-form__title"><?= $title ?></p><?php endif; ?>
    <?php if (!empty($subtitle)): ?><p class="lead-form__sub"><?= e($subtitle) ?></p><?php endif; ?>
    <?= csrf_field() ?>
    <input type="hidden" name="form_type" value="<?= e($form_type) ?>">
    <input type="hidden" name="source_page" value="<?= e(current_path()) ?>">
    <input type="hidden" name="ts" value="<?= time() ?>">
    <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
    <?php if ($compact): ?><input type="hidden" name="package" value="<?= e($pkgSel) ?>" data-package-field><?php endif; ?>

    <div class="lead-form__grid">
        <div class="field">
            <label for="<?= $p ?>-name" class="sr-only">Full name</label>
            <input id="<?= $p ?>-name" type="text" name="name" placeholder="Full Name *" autocomplete="name" required value="<?= e($old['name'] ?? '') ?>">
        </div>
        <div class="field">
            <label for="<?= $p ?>-email" class="sr-only">Email</label>
            <input id="<?= $p ?>-email" type="email" name="email" placeholder="Email Address *" autocomplete="email" required value="<?= e($old['email'] ?? '') ?>">
        </div>
        <div class="field">
            <label for="<?= $p ?>-phone" class="sr-only">Phone</label>
            <input id="<?= $p ?>-phone" type="tel" name="phone" placeholder="Phone Number *" autocomplete="tel" required value="<?= e($old['phone'] ?? '') ?>">
        </div>
        <div class="field">
            <label for="<?= $p ?>-service" class="sr-only">Service</label>
            <select id="<?= $p ?>-service" name="service">
                <option value="">Select a Service</option>
                <?php foreach (service_options() as $slug => $name): ?>
                    <option value="<?= e($slug) ?>"<?= ($old['service'] ?? $selected) === $slug ? ' selected' : '' ?>><?= e($name) ?></option>
                <?php endforeach; ?>
                <option value="full-package"<?= ($old['service'] ?? $selected) === 'full-package' ? ' selected' : '' ?>>Complete Publishing Package</option>
            </select>
        </div>
        <?php if (!$compact): ?>
        <div class="field">
            <label for="<?= $p ?>-package" class="sr-only">Package</label>
            <select id="<?= $p ?>-package" name="package">
                <option value="">Interested in a package?</option>
                <?php foreach ($pkgNames as $n): ?><option<?= $pkgSel === $n ? ' selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?>
                <option value="Custom"<?= $pkgSel === 'Custom' ? ' selected' : '' ?>>Not sure / custom plan</option>
            </select>
        </div>
        <div class="field">
            <label for="<?= $p ?>-ms" class="sr-only">Manuscript status</label>
            <select id="<?= $p ?>-ms" name="manuscript_status">
                <option value="">Where is your book today?</option>
                <?php foreach (['Just an idea', 'Partially written', 'Manuscript complete', 'Already published'] as $o): ?>
                    <option<?= ($old['manuscript_status'] ?? '') === $o ? ' selected' : '' ?>><?= e($o) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="<?= $p ?>-budget" class="sr-only">Budget</label>
            <select id="<?= $p ?>-budget" name="budget">
                <option value="">Estimated Budget</option>
                <?php foreach (['Under $1,000', '$1,000 – $3,000', '$3,000 – $7,500', '$7,500 – $15,000', '$15,000+', 'Not sure yet'] as $o): ?>
                    <option<?= ($old['budget'] ?? '') === $o ? ' selected' : '' ?>><?= e($o) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
        <div class="field field--full">
            <label for="<?= $p ?>-message" class="sr-only">Message</label>
            <textarea id="<?= $p ?>-message" name="message" rows="<?= $compact ? 3 : 4 ?>" placeholder="Tell us briefly about your book..."><?= e($old['message'] ?? '') ?></textarea>
        </div>
    </div>
    <button type="submit" class="btn btn--red btn--block btn--lg"><?= e($button) ?> <?= icon('arrow', 'icon icon--xs') ?></button>
    <p class="form-msg<?= $error ? ' is-error' : '' ?>" role="alert"><?= e($error) ?></p>
    <p class="lead-form__note"><?= icon('lock', 'icon icon--xs') ?> Your information is 100% secure and confidential.</p>
</form>

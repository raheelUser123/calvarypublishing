<?php
/** Detailed contact / quote form (contact page). */
$old   = $GLOBALS['__form_old'] ??= (flash('form_old') ?? []);
$error = $GLOBALS['__form_error'] ??= (flash('form_error') ?? '');
$bookKey = $old['catalog_book'] ?? $_GET['book'] ?? '';
$catalogBook = is_string($bookKey) ? book_by_slug($bookKey) : null;
$o = fn($k) => e($old[$k] ?? '');
$sel = function ($name, $label, $opts, $icon, $req = false) use ($old) {
    $v = $old[$name] ?? ($name === 'service' ? ($_GET['service'] ?? '') : '');
    echo '<div class="field cf__field"><label for="cf-' . $name . '">' . e($label) . ($req ? ' <span>*</span>' : '') . '</label><div class="cf__control">' . icon($icon) . '<select id="cf-' . $name . '" name="' . $name . '"' . ($req ? ' required' : '') . '><option value="">' . ($name === 'service' ? 'Select a Service' : 'Select an option') . '</option>';
    foreach ($opts as $k => $l) {
        $val = is_int($k) ? $l : $k;
        echo '<option value="' . e($val) . '"' . ($v === $val ? ' selected' : '') . '>' . e($l) . '</option>';
    }
    echo '</select></div></div>';
};
?>
<form class="cf js-form" action="/submit" method="post" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="form_type" value="contact">
    <input type="hidden" name="require_agree" value="1">
    <?php if ($catalogBook): ?>
        <input type="hidden" name="catalog_book" value="<?= e($catalogBook['slug']) ?>">
        <p><strong>Book inquiry</strong> &middot; <?= e($catalogBook['title']) ?></p>
    <?php endif; ?>
    <input type="hidden" name="source_page" value="<?= e(current_path() . ($catalogBook ? '?book=' . rawurlencode($catalogBook['slug']) : '')) ?>">
    <input type="hidden" name="ts" value="<?= time() ?>">
    <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">

    <fieldset>
        <legend>Personal Details</legend>
        <div class="cf__grid">
            <div class="field cf__field"><label for="cf-name">Full Name <span>*</span></label><div class="cf__control"><?= icon('users') ?><input id="cf-name" name="name" type="text" placeholder="John Doe" autocomplete="name" required value="<?= $o('name') ?>"></div></div>
            <div class="field cf__field"><label for="cf-email">Email Address <span>*</span></label><div class="cf__control"><?= icon('mail') ?><input id="cf-email" name="email" type="email" placeholder="john@example.com" autocomplete="email" required value="<?= $o('email') ?>"></div></div>
            <div class="field cf__field"><label for="cf-phone">Phone Number <span>*</span></label><div class="cf__control"><?= icon('phone') ?><input id="cf-phone" name="phone" type="tel" placeholder="+1 (555) 000-0000" autocomplete="tel" required value="<?= $o('phone') ?>"></div></div>
            <?php $sel('contact_method', 'Preferred Contact Method', ['Phone call', 'Email', 'Text message', 'WhatsApp'], 'chat'); ?>
        </div>
    </fieldset>

    <?php if (!$catalogBook): ?>
    <fieldset>
        <legend>Manuscript &amp; Book Details</legend>
        <div class="cf__grid">
            <div class="field cf__field"><label for="cf-book_title">Book Title (if any)</label><div class="cf__control"><?= icon('book') ?><input id="cf-book_title" name="book_title" type="text" placeholder="Enter your book title" value="<?= $o('book_title') ?>"></div></div>
            <?php $sel('genre', 'Genre', ['Christian Living / Devotional', 'Bible Study / Theology', 'Memoir / Testimony', 'Fiction', "Children's Book", 'Poetry', 'Self-Help', 'Business / Leadership', 'Other'], 'book-open'); ?>
            <?php $sel('manuscript_status', 'Manuscript Status', ['Just an idea', 'Partially written', 'Manuscript complete', 'Already published'], 'file', true); ?>
            <?php $sel('word_count', 'Approx. Word Count', ['Under 20,000', '20,000 to 50,000', '50,000 to 80,000', '80,000 to 120,000', '120,000+', 'Not sure'], 'layout'); ?>
            <div class="field cf__field"><label for="cf-target_date">Target Publish Date</label><div class="cf__control"><?= icon('clock') ?><input id="cf-target_date" name="target_date" type="date" value="<?= $o('target_date') ?>"></div></div>
            <div class="field cf__field"><label for="cf-manuscript_link">Manuscript Link</label><div class="cf__control"><?= icon('send') ?><input id="cf-manuscript_link" name="manuscript_link" type="url" placeholder="Google Drive / Dropbox link (optional)" value="<?= $o('manuscript_link') ?>"></div><small class="cf__hint">Share a view link to your file. We'll keep it confidential.</small></div>
        </div>
    </fieldset>

    <fieldset>
        <legend>Service Requirements</legend>
        <div class="cf__grid">
            <?php $sel('service', 'Service Interested In', service_options() + ['full-package' => 'Complete Publishing Package'], 'layout', true); ?>
            <?php $sel('budget', 'Estimated Budget', ['Under $1,000', '$1,000 to $3,000', '$3,000 to $7,500', '$7,500 to $15,000', '$15,000+', 'Not sure yet'], 'dollar'); ?>
            <?php $sel('heard_about', 'How Did You Hear About Us?', ['Google search', 'Social media', 'Church / ministry', 'Friend or family', 'Podcast or event', 'Other'], 'search'); ?>
            <?php $sel('first_time', 'Are You a First-Time Author?', ['Yes', 'No'], 'pen'); ?>
        </div>
    </fieldset>

    <?php endif; ?>

    <fieldset>
        <legend>Additional Details</legend>
        <div class="field cf__field"><label for="cf-message"><?= $catalogBook ? 'How can we help with this book?' : 'Tell us about your book' ?></label><textarea id="cf-message" name="message" rows="4" placeholder="<?= $catalogBook ? 'Tell us what you would like to know.' : 'What is your book about, and how can we help?' ?>"><?= $o('message') ?></textarea></div>
        <label class="cf__check field"><input type="checkbox" name="agree" value="1" required> <span>I agree to the <a href="/terms-and-conditions" target="_blank">Terms &amp; Conditions</a> and <a href="/privacy-policy" target="_blank">Privacy Policy</a>.</span></label>
    </fieldset>

    <button type="submit" class="btn btn--red btn--lg">Submit Request <?= icon('arrow', 'icon icon--xs') ?></button>
    <p class="form-msg<?= $error ? ' is-error' : '' ?>" role="alert"><?= e($error) ?></p>
</form>

<?php
/**
 * POST /submit — handles every form on the site (AJAX or normal POST).
 */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/contact-us');
}

$back = $_POST['source_page'] ?? '/contact-us';
if (!is_string($back) || $back === '' || $back[0] !== '/' || strpos($back, '//') === 0) {
    $back = '/contact-us';
}

$fail = function (string $message, array $errors = []) use ($back) {
    if (is_ajax()) {
        json_response(['ok' => false, 'message' => $message, 'errors' => $errors], 422);
    }
    flash('form_error', $message);
    flash('form_old', array_diff_key($_POST, ['g-recaptcha-response' => true]));
    redirect($back . '#form');
};

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    $fail('Your session expired. Please refresh the page and try again.');
}

// Silently accept spam so bots get no signal.
if (LeadService::isSpam($_POST)) {
    is_ajax() ? json_response(['ok' => true, 'redirect' => link_to('thank-you')]) : redirect('/thank-you');
}

[$data, $errors] = LeadService::validate($_POST);
if ($errors) {
    $fail(reset($errors), $errors);
}

if (!Recaptcha::verify($_POST['g-recaptcha-response'] ?? null)) {
    $fail('We could not verify this submission. Please try again.');
}

try {
    $stored = LeadService::store($data);
} catch (Throwable $e) {
    error_log('Submission storage failed: ' . $e->getMessage());
    $fail('We could not save your request. Please try again.');
}
if (empty($stored['duplicate'])) {
    LeadService::notify($data, $stored);
}

$_SESSION['lead_submitted'] = $data['form_type'];

if ($data['form_type'] === 'newsletter') {
    $msg = 'Thank you for subscribing!';
    if (is_ajax()) {
        json_response(['ok' => true, 'message' => $msg]);
    }
    flash('newsletter_ok', $msg);
    redirect($back . '#newsletter');
}

is_ajax() ? json_response(['ok' => true, 'redirect' => link_to('thank-you')]) : redirect('/thank-you');

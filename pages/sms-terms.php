<?php
// NOTE: Template SMS terms. Have them reviewed by a qualified attorney and match them to your SMS provider's requirements (A2P 10DLC / TCPA) before launch.
$page = ['title' => 'SMS Terms & Conditions | Calvary Publishers', 'description' => 'Terms for receiving text messages from Calvary Publishers, including consent, message frequency, costs and how to opt out.', 'keywords' => 'sms terms, text message terms, sms opt out', 'breadcrumbs' => ['SMS Terms & Conditions' => '/sms-terms']];
$heading = 'SMS Terms &amp; <span>Conditions</span>';
$name = e(config('name'));
$sections = [
    'Program Description' => "<p>{$name} may send text messages about your enquiry, project updates, appointment reminders and, if you agree, occasional offers related to our publishing services.</p>",
    'Consent' => '<p>By providing your mobile number and agreeing to receive texts, you consent to receive SMS messages from us at that number. Consent is not a condition of purchasing any service.</p>',
    'Message Frequency' => '<p>Message frequency varies depending on your project and the communications you request.</p>',
    'Costs' => '<p>Message and data rates may apply, according to your mobile plan. We do not charge for text messages.</p>',
    'How to Opt Out' => '<p>Reply <strong>STOP</strong> to any message to stop receiving texts. You will receive one confirmation message and no further texts unless you opt in again.</p>',
    'Help' => '<p>Reply <strong>HELP</strong> for assistance, or contact us using the details below.</p>',
    'Privacy' => '<p>We do not sell or share your mobile number or SMS consent with third parties for their marketing. See our <a href="/privacy-policy">Privacy Policy</a> for how we handle personal information.</p>',
    'Carrier Liability' => '<p>Mobile carriers are not liable for delayed or undelivered messages.</p>',
];
require __DIR__ . '/_legal.php';

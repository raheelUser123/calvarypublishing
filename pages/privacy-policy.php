<?php
// NOTE: Template policy — have it reviewed by a qualified attorney before launch.
$page = ['title' => 'Privacy Policy | Calvary Publishers', 'description' => 'Read how Calvary Publishers collects, uses and protects your personal information.', 'keywords' => 'privacy policy', 'breadcrumbs' => ['Privacy Policy' => '/privacy-policy']];
$heading = 'Privacy <span>Policy</span>';
$name = e(config('name'));
$sections = [
    'Introduction' => "<p>{$name} (\"we\", \"us\", \"our\") respects your privacy. This Privacy Policy explains how we collect, use, disclose and safeguard your information when you visit our website or use our services.</p>",
    'Information We Collect' => '<p>We collect information you provide directly, such as your name, email address, phone number, details about your book project and any files you send us. We also automatically collect limited technical data such as IP address, browser type, pages visited and referring URLs, including through cookies and analytics tools.</p>',
    'How We Use Your Information' => '<ul><li>To respond to inquiries and provide quotes and consultations</li><li>To deliver the services you purchase</li><li>To send project updates and, with consent, newsletters and offers</li><li>To improve our website, services and marketing</li><li>To comply with legal obligations and prevent fraud</li></ul>',
    'Sharing Your Information' => '<p>We do not sell your personal information. We share data only with trusted service providers who help us operate our business (such as hosting, email, CRM, payment processing and analytics), with publishing and distribution partners as needed to publish your book, or when required by law.</p>',
    'Your Manuscript' => '<p>Your manuscript and creative materials remain your property. They are kept confidential and used only to provide the services you request.</p>',
    'Cookies' => '<p>We use cookies to keep forms secure, remember preferences and understand site usage. You can control cookies through your browser settings.</p>',
    'Data Security & Retention' => '<p>We use reasonable administrative, technical and physical safeguards to protect your information and retain it only as long as necessary for the purposes described or as required by law.</p>',
    'Your Rights' => '<p>Depending on where you live, you may have the right to access, correct, delete or restrict use of your personal information, and to opt out of marketing emails at any time using the unsubscribe link or by contacting us.</p>',
    "Children's Privacy" => '<p>Our website is not directed to children under 13, and we do not knowingly collect personal information from them.</p>',
    'Changes to This Policy' => '<p>We may update this policy from time to time. Changes take effect when posted on this page.</p>',
];
require __DIR__ . '/_legal.php';

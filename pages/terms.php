<?php
// NOTE: Template terms — have them reviewed by a qualified attorney before launch.
$page = ['title' => 'Terms & Conditions | Calvary Publishers', 'description' => 'Terms and conditions for using the Calvary Publishers website and services.', 'keywords' => 'terms and conditions', 'breadcrumbs' => ['Terms & Conditions' => '/terms-and-conditions']];
$heading = 'Terms &amp; <span>Conditions</span>';
$name = e(config('name'));
$sections = [
    'Acceptance of Terms' => "<p>By accessing this website or engaging {$name} for services, you agree to these Terms & Conditions. If you do not agree, please do not use our website or services.</p>",
    'Services' => '<p>We provide book writing, editing, design, formatting, illustration, audiobook, website, publishing and marketing services. The specific scope, deliverables, timeline and fees for each project are defined in your written proposal or service agreement.</p>',
    'Client Responsibilities' => '<p>You agree to provide accurate information, timely feedback and materials you have the right to use. You are responsible for the content of your book, including ensuring it does not infringe the rights of others.</p>',
    'Intellectual Property & Royalties' => '<p>Upon full payment, you own all rights to your manuscript and the final deliverables created for you, and you retain 100% of royalties earned from your book. We may display cover artwork in our portfolio unless you request otherwise in writing.</p>',
    'Payments' => '<p>Fees, payment schedules and milestones are set out in your agreement. Work may be paused for overdue invoices.</p>',
    'No Guarantee of Sales' => '<p>While we use proven publishing and marketing practices, we cannot guarantee specific sales figures, rankings, reviews or bestseller status.</p>',
    'Limitation of Liability' => "<p>To the maximum extent permitted by law, {$name} is not liable for indirect, incidental or consequential damages, and our total liability is limited to the amount you paid for the service in question.</p>",
    'Governing Law' => '<p>These terms are governed by the laws of the State of Texas, USA, without regard to its conflict-of-law rules.</p>',
];
require __DIR__ . '/_legal.php';

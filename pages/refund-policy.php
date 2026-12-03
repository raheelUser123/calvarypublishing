<?php
// NOTE: Template policy — adjust to your actual refund terms.
$page = ['title' => 'Refund Policy | Calvary Publishers', 'description' => 'Calvary Publishers refund and cancellation policy.', 'keywords' => 'refund policy', 'breadcrumbs' => ['Refund Policy' => '/refund-policy']];
$heading = 'Refund <span>Policy</span>';
$sections = [
    'Our Commitment' => '<p>We want every author to be delighted with their experience. If something is not right, please contact your project manager first — most concerns can be resolved quickly with revisions.</p>',
    'Eligibility for Refunds' => '<ul><li><strong>Before work begins:</strong> full refund, less any non-refundable third-party costs (such as ISBNs).</li><li><strong>After work begins:</strong> a partial refund for milestones not yet started.</li><li><strong>Completed milestones:</strong> work that has been delivered and approved is non-refundable.</li></ul>',
    'Non-Refundable Items' => '<p>Third-party fees such as ISBNs, copyright registration, advertising spend, printing and proof copies are non-refundable once purchased.</p>',
    'How to Request a Refund' => '<p>Email us with your name, project details and reason for the request. We respond within 5 business days, and approved refunds are issued to the original payment method within 10 business days.</p>',
];
require __DIR__ . '/_legal.php';

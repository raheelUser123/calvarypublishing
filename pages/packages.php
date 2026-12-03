<?php
$page = [
    'title'       => 'Book Publishing Packages & Pricing | Calvary Publishers',
    'description' => 'Affordable, transparent book publishing packages. Editing, cover design, formatting, ISBN, Amazon and worldwide distribution with 100% royalties. Custom ghostwriting quotes available.',
    'keywords'    => 'book publishing packages, self publishing cost, book publishing prices, how much to publish a book, publishing packages for authors',
    'breadcrumbs' => ['Packages' => '/packages'],
];
require BASE_PATH . '/includes/header.php';
component('page-hero', ['title' => 'Publishing <span>Packages</span> &amp; Pricing', 'eyebrow' => 'Transparent pricing', 'text' => 'Flat-rate packages with no hidden fees. Need something different? We will build a custom plan for your book.', 'crumbs' => ['Packages' => '/packages']]);
component('packages');
?>
<section class="section compare">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Compare</p>
            <h2 class="section-title">Why Authors Choose <span>Calvary</span></h2>
        </div>
        <div class="table-wrap">
            <table class="compare__table">
                <thead><tr><th></th><th>Calvary Publishers</th><th>Traditional Publisher</th><th>DIY Self-Publishing</th></tr></thead>
                <tbody>
                <?php foreach ([
                    ['Royalties you keep', '100%', '7–15%', '100%'],
                    ['Rights ownership', 'You', 'Publisher', 'You'],
                    ['Time to publish', '4–8 weeks', '12–24 months', 'Varies'],
                    ['Professional editing & design', true, true, false],
                    ['Dedicated project manager', true, false, false],
                    ['Creative control', true, false, true],
                    ['Marketing support', true, 'Limited', false],
                ] as $row): ?>
                    <tr>
                        <th scope="row"><?= e($row[0]) ?></th>
                        <?php for ($i = 1; $i <= 3; $i++): $v = $row[$i]; ?>
                            <td<?= $i === 1 ? ' class="is-highlight"' : '' ?>><?php if ($v === true) echo '<span class="yes">' . icon('check') . '</span>'; elseif ($v === false) echo '<span class="no">' . icon('close') . '</span>'; else echo e($v); ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php
component('cta-banner');
component('faq');
require BASE_PATH . '/includes/footer.php';

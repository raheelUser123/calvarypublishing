<?php
/** Home services: sticky book mockup on the left, outlined service cards on the right. */
$services = data('services'); $books = data('books');
$show = $show ?? ['ghostwriting-services', 'book-editing-services', 'book-cover-design', 'book-formatting', 'book-publishing-services', 'book-marketing-services', 'audiobook-production'];
?>
<section class="sec services-split">
    <div class="container">
        <div class="sec-head">
            <p class="kicker kicker--caps">Our Services</p>
            <h2>All-in-One Book Publishing Services</h2>
            <p><span class="accent">Why juggle several companies when one team can handle it all?</span> From writing and editing to publishing and marketing, we take care of every step — so you can stay focused on your message while we handle everything else.</p>
        </div>
        <div class="services-split__grid">
            <div class="services-split__visual" aria-hidden="true">
                <div class="device-pair">
                    <img class="device-pair__book" src="<?= e(book_image($books[9])) ?>" alt="" width="400" height="600" loading="lazy">
                    <div class="tablet"><img src="<?= e(book_image($books[9])) ?>" alt="" width="400" height="600" loading="lazy"></div>
                </div>
            </div>
            <div class="services-split__list">
                <?php foreach ($show as $slug): if (empty($services[$slug])) continue; $s = $services[$slug]; ?>
                    <a href="/<?= e($slug) ?>" class="ocard ocard--link">
                        <span class="ocard__icon"><?= icon($s['icon']) ?></span>
                        <div><h3><?= e($s['name']) ?></h3><p><?= e($s['short']) ?></p><span class="ocard__more">Learn more <?= icon('arrow', 'icon icon--xs') ?></span></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

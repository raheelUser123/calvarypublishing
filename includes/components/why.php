<?php
/** "Why us" — image composition + outlined feature cards. Vars: $kicker, $title, $sub, $items */
$books = data('books');
$items = $items ?? [
    ['icon' => 'award',  't' => 'Bookstore-Quality Results', 'd' => 'Your book is edited, designed and produced to the same standard as titles from major publishers, so it sits proudly beside them on any shelf.'],
    ['icon' => 'users',  't' => 'A Dedicated Project Manager', 'd' => 'One friendly point of contact guides you from first call to launch day, keeps every step on schedule and answers your questions along the way.'],
    ['icon' => 'palette','t' => 'Your Book, Your Decisions', 'd' => 'You approve every edit, cover concept and layout. Our experts advise — you stay in full creative control and keep 100% of your rights.'],
    ['icon' => 'globe',  't' => 'Worldwide Distribution & Marketing', 'd' => 'We publish in print, ebook and audio across major retailers, then help you reach the readers who need your message most.'],
];
?>
<section class="sec why">
    <div class="container">
        <div class="sec-head">
            <p class="kicker kicker--caps"><?= e($kicker ?? 'Why Calvary') ?></p>
            <h2><?= $title ?? 'Publishing Your Book' ?></h2>
            <p class="sec-head__sub"><?= $sub ?? 'Has Never Felt This <em class="accent">Simple</em>' ?></p>
        </div>
        <div class="why__grid">
            <div class="studio" aria-hidden="true">
                <div class="studio__shelf">
                    <?php foreach (array_slice($books, 0, 7) as $book): ?><span style="--c:<?= e($book['palette'][0]) ?>"></span><?php endforeach; ?>
                </div>
                <img class="studio__book studio__book--back" src="<?= e(book_image($books[2])) ?>" alt="" width="400" height="600" loading="lazy">
                <img class="studio__book studio__book--front" src="<?= e(book_image($books[0])) ?>" alt="" width="400" height="600" loading="lazy">
                <div class="studio__laptop"><div class="studio__screen"><span></span><span></span><span></span><span></span><span></span></div></div>
                <div class="studio__mug">Write</div>
                <div class="studio__chip studio__chip--1"><?= icon('check-circle') ?> Manuscript approved</div>
                <div class="studio__chip studio__chip--2"><?= icon('star') ?> Cover concept #2</div>
            </div>
            <div class="why__cards">
                <?php foreach ($items as $it): ?>
                    <div class="ocard">
                        <span class="ocard__icon"><?= icon($it['icon']) ?></span>
                        <div><h3><?= e($it['t']) ?></h3><p><?= e($it['d']) ?></p></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

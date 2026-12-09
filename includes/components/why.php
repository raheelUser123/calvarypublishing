<?php
/** "Why us" — image composition + outlined feature cards. Vars: $kicker, $title, $sub, $items */
$items = $items ?? [
    ['icon' => 'award',  't' => 'Bookstore-Quality Results', 'd' => 'Your book is edited, designed and produced to the same standard as titles from major publishers, so it sits proudly beside them on any shelf.'],
    ['icon' => 'users',  't' => 'A Dedicated Project Manager', 'd' => 'One friendly point of contact guides you from first call to launch day, keeps every step on schedule and answers your questions along the way.'],
    ['icon' => 'palette','t' => 'Your Book, Your Decisions', 'd' => 'You approve every edit, cover concept and layout. Our experts advise. You stay in full creative control and keep 100% of your rights.'],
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
            <img class="why__photo" src="/assets/img/picturenew.webp" alt="" width="1376" height="768" loading="lazy" decoding="async">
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

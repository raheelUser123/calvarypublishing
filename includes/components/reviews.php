<?php
$list = data('testimonials');
$rows = [$list, array_reverse($list)];
$t = data('trust');
?>
<section class="sec reviews">
    <div class="container">
        <div class="sec-head">
            <h2 class="h-md"><?= e($t['authors']) ?> <span class="accent">Authors</span>, One Mission: <span class="accent">Their Story</span></h2>
        </div>
    </div>
    <?php foreach ($rows as $r => $row): ?>
        <div class="marquee marquee--slow<?= $r ? ' marquee--reverse' : '' ?>">
            <div class="marquee__track">
                <?php for ($i = 0; $i < 2; $i++): foreach ($row as $rv): ?>
                    <blockquote class="rcard"<?= $i ? ' aria-hidden="true"' : '' ?>>
                        <p><?= e($rv['text']) ?></p>
                        <footer>
                            <?php if (!empty($rv['avatar'])): ?>
                                <img class="rcard__avatar" src="<?= e($rv['avatar']) ?>" alt="" width="40" height="40" loading="lazy" decoding="async">
                            <?php else: ?>
                                <span class="rcard__avatar" aria-hidden="true"><?= e(strtoupper(substr($rv['name'], 0, 1))) ?></span>
                            <?php endif; ?>
                            <span>
                                <strong><?= e($rv['name']) ?></strong>
                                <?php $rating = (int) ($rv['rating'] ?? 0); ?>
                                <?php if ($rating >= 1 && $rating <= 5): ?>
                                    <span class="stars-inline" role="img" aria-label="<?= $rating ?> out of 5 stars"><?= str_repeat('&#9733;', $rating) ?></span>
                                <?php endif; ?>
                            </span>
                        </footer>
                        <span class="rcard__quote" aria-hidden="true">&rdquo;</span>
                    </blockquote>
                <?php endforeach; endfor; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>

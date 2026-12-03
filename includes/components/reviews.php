<?php
$list = data('testimonials');
$rows = [$list, array_reverse($list)];
$t = data('trust');
?>
<section class="sec reviews">
    <div class="container">
        <div class="sec-head">
            <h2 class="h-md"><?= e($t['authors']) ?> <span class="accent">Authors</span>, One Mission: <span class="accent">Their Story</span></h2>
            <p>No tech skills. No design background. Just their story, brought to life.</p>
        </div>
    </div>
    <?php foreach ($rows as $r => $row): ?>
        <div class="marquee marquee--slow<?= $r ? ' marquee--reverse' : '' ?>">
            <div class="marquee__track">
                <?php for ($i = 0; $i < 2; $i++): foreach ($row as $rv): ?>
                    <blockquote class="rcard"<?= $i ? ' aria-hidden="true"' : '' ?>>
                        <p><?= e($rv['text']) ?></p>
                        <footer>
                            <span class="rcard__avatar"><?= e(strtoupper(substr($rv['name'], 0, 1))) ?></span>
                            <span><strong><?= e($rv['name']) ?></strong><span class="stars-inline" aria-label="<?= (int) $rv['rating'] ?> out of 5"><?= str_repeat('★', (int) $rv['rating']) ?></span></span>
                        </footer>
                        <span class="rcard__quote" aria-hidden="true">&rdquo;</span>
                    </blockquote>
                <?php endforeach; endfor; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>

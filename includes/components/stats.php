<section class="stats">
    <div class="container stats__grid">
        <?php foreach (data('stats') as $st): ?>
            <div class="stat">
                <strong><span data-count="<?= (int) $st['n'] ?>"><?= (int) $st['n'] ?></span><?= e($st['s']) ?></strong>
                <span><?= e($st['l']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="platforms" aria-label="Distribution platforms">
    <div class="container platforms__inner">
        <p class="platforms__label">Publish &amp; distribute on</p>
        <div class="platforms__track">
            <div class="platforms__list">
                <?php for ($i = 0; $i < 2; $i++): foreach (data('platforms') as $pf): ?>
                    <span class="platforms__item"<?= $i ? ' aria-hidden="true"' : '' ?>><?= e($pf) ?></span>
                <?php endforeach; endfor; ?>
            </div>
        </div>
    </div>
</section>

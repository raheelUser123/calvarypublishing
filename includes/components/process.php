<section class="section process">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">How it works</p>
            <h2 class="section-title">Your Simple Path to <span>Published Author</span></h2>
            <p class="section-lead">A clear, guided process with a dedicated project manager by your side from consultation to launch day.</p>
        </div>
        <ol class="process__list">
            <?php foreach (data('process') as $i => $step): ?>
                <li class="process__step">
                    <span class="process__num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <span class="process__icon"><?= icon($step['icon']) ?></span>
                    <h3><?= e($step['t']) ?></h3>
                    <p><?= e($step['d']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

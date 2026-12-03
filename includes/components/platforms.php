<?php $list = data('platforms'); ?>
<div class="retailers" aria-label="Where your book can be sold">
    <div class="retailers__track">
        <?php for ($i = 0; $i < 2; $i++): foreach ($list as $k => $name): ?>
            <span class="retailers__item retailers__item--<?= $k % 4 ?>"<?= $i ? ' aria-hidden="true"' : '' ?>><?= e($name) ?></span>
        <?php endforeach; endfor; ?>
    </div>
</div>

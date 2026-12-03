<section class="section testimonials">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow eyebrow--light">Author stories</p>
            <h2 class="section-title section-title--light">What Our Authors <span>Are Saying</span></h2>
        </div>
        <div class="slider" data-slider>
            <div class="slider__track">
                <?php foreach (data('testimonials') as $t): ?>
                    <blockquote class="testimonial">
                        <span class="testimonial__quote"><?= icon('quote') ?></span>
                        <div class="stars" aria-label="<?= (int) $t['rating'] ?> out of 5 stars"><?= str_repeat(icon('star', 'icon icon--sm'), (int) $t['rating']) ?></div>
                        <p><?= e($t['text']) ?></p>
                        <footer>
                            <span class="testimonial__avatar" aria-hidden="true"><?= e(strtoupper(substr($t['name'], 0, 1))) ?></span>
                            <span><strong><?= e($t['name']) ?></strong><small><?= e($t['role']) ?></small></span>
                        </footer>
                    </blockquote>
                <?php endforeach; ?>
            </div>
            <div class="slider__controls">
                <button type="button" class="slider__btn" data-prev aria-label="Previous testimonial"><?= icon('arrow') ?></button>
                <div class="slider__dots" data-dots></div>
                <button type="button" class="slider__btn" data-next aria-label="Next testimonial"><?= icon('arrow') ?></button>
            </div>
        </div>
    </div>
</section>

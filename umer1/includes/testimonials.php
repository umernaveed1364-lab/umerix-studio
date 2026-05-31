<section class="section alt" id="testimonials">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Reviews</span>
            <h2 class="section-title">What Clients <span class="gradient-text">Say</span></h2>
        </div>
        <div class="testimonials-grid">
            <?php foreach ($testimonials as $t): ?>
            <div class="glass-card testimonial-card reveal">
                <i class="fas fa-quote-left quote-icon"></i>
                <p class="testimonial-text">"<?= $t[2] ?>"</p>
                <div class="testimonial-author">
                    <div class="author-avatar"><?= strtoupper($t[0][0]) ?></div>
                    <div><h4><?= $t[0] ?></h4><span><?= $t[1] ?></span></div>
                </div>
                <div class="stars">★★★★★</div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
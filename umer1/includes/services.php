<section class="section" id="services">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">What I Offer</span>
            <h2 class="section-title">My <span class="gradient-text">Services</span></h2>
        </div>
        <div class="services-grid">
            <?php foreach ($services as $s): ?>
            <div class="glass-card service-card reveal">
                <div class="service-icon"><i class="fas <?= $s[0] ?>"></i></div>
                <h3><?= $s[1] ?></h3>
                <p><?= $s[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
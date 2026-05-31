<section class="section" id="experience">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">My Journey</span>
            <h2 class="section-title">Work <span class="gradient-text">Experience</span></h2>
        </div>
        <div class="timeline">
            <?php foreach ($experience as $i => $e): ?>
            <div class="timeline-item <?= $i % 2 ? 'right' : 'left' ?> reveal">
                <div class="glass-card timeline-content">
                    <span class="timeline-date"><?= $e[0] ?></span>
                    <h3><?= $e[1] ?></h3>
                    <p><?= $e[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
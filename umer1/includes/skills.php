<section class="section alt" id="skills">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">My Skills</span>
            <h2 class="section-title">Technical <span class="gradient-text">Expertise</span></h2>
        </div>
        <div class="skills-grid">
            <?php foreach ($skills as $group => $items): ?>
            <div class="glass-card skill-card reveal">
                <h3 class="skill-group"><?= $group ?></h3>
                <?php foreach ($items as $name => $percent): ?>
                <div class="skill-item">
                    <div class="skill-label"><span><?= $name ?></span><span><?= $percent ?>%</span></div>
                    <div class="progress"><div class="progress-bar" data-percent="<?= $percent ?>"></div></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
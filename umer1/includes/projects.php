<section class="section alt" id="projects">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Portfolio</span>
            <h2 class="section-title">Featured <span class="gradient-text">Projects</span></h2>
        </div>
        <div class="projects-grid">
            <?php foreach ($projects as $i => $p): ?>
            <div class="glass-card project-card reveal">
                <div class="project-thumb">
                    <img src="https://placehold.co/600x400/0a0a18/<?= $i % 2 ? 'a855f7' : '00f0ff' ?>?text=<?= urlencode($p[0]) ?>" alt="<?= $p[0] ?> by UMERIX STUDIOS">
                    <div class="project-overlay">
                        <a href="#" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> Live Preview</a>
                        <a href="#" class="btn btn-sm btn-glass"><i class="fab fa-github"></i> GitHub</a>
                    </div>
                </div>
                <div class="project-info">
                    <h3><?= $p[0] ?></h3>
                    <p><?= $p[1] ?></p>
                    <div class="tags"><?php foreach ($p[2] as $tech): ?><span class="tag"><?= $tech ?></span><?php endforeach; ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="section stats-section" id="stats">
    <div class="container">
        <div class="stats-grid">
            <?php foreach ($stats as $st): ?>
            <div class="glass-card stat-card reveal">
                <h2 class="counter" data-target="<?= $st[0] ?>">0</h2><span class="stat-plus"><?= $st[1] ?></span>
                <p><?= $st[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
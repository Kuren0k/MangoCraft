
<section class="section">
    <div class="container">
        <h2 class="title">Блог MangoCraft</h2>
        <div class="grid cols-3">
            <?php foreach ($items as $it): ?>
                <div class="card post-card reveal">
                    <h3><a href="<?= $base ?>/post/<?= $it['slug'] ?>"><?= htmlspecialchars($it['title']) ?></a></h3>
                    <small><?= htmlspecialchars($it['date']) ?></small>
                    <p><?= htmlspecialchars($it['excerpt']) ?></p>
                    <a class="btn ghost more" href="<?= $base ?>/post/<?= $it['slug'] ?>">Читать</a>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($total > 1): ?>
            <div class="center" style="margin-top:18px">
                <?php for ($i=1;$i<=$total;$i++): ?>
                    <a class="btn ghost" href="<?= $base ?>/blog/page/<?= $i ?>" <?= $i===$page?'style="filter:brightness(1.2)"':'' ?>><?= $i ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

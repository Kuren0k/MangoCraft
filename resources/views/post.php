
<section class="section">
    <div class="container">
        <article class="card reveal">
            <h1><?= htmlspecialchars($meta['title'] ?? 'Пост') ?></h1>
            <?php if (!empty($meta['date'])): ?><small style="color:var(--muted)"><?= htmlspecialchars($meta['date']) ?></small><?php endif; ?>
            <?= $html ?>
        </article>
    </div>
</section>

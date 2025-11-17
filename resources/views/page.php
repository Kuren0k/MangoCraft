<?php if (!empty($notFound)): ?>
    <section class="section">
        <div class="container">
            <div class="card center">
                <h1>404</h1>
                <p>Страница не найдена.</p>
            </div>
        </div>
    </section>
<?php else: ?>
    <section class="section">
        <div class="container">
            <article class="card reveal">
                <?= $html ?>
            </article>
        </div>
    </section>
<?php endif; ?>

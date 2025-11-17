<!doctype html>
<html lang="ru">
<meta charset="utf-8">
<link rel="stylesheet" href="../public/assets/style.css">
<body>
<div class="container">
    <div class="nav">
        <div class="brand">
            <span class="dot" style="background:#00FF00"></span> Admin
        </div>
        <div><a class="btn ghost" href="?a=logout">Выход</a></div>
    </div>

    <?php if (!empty($_GET['saved'])): ?>
        <div class="notice">Сохранено ✅</div>
    <?php endif; ?>

    <div class="grid cols-3">
        <div class="card">
            <h3>Страницы</h3>
            <ul>
                <?php foreach ($pages as $p): ?>
                    <li><a href="#ed-<?= md5($p) ?>"><?= basename($p) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="card">
            <h3>Посты</h3>
            <ul>
                <?php foreach ($posts as $p): ?>
                    <li><a href="#ed-<?= md5($p) ?>"><?= basename($p) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="card">
            <h3>Подсказки</h3>
            <pre>---
title: Заголовок
description: Описание
date: 2025-10-01
tags: фитнес, силовые
---</pre>
        </div>
    </div>

    <?php foreach (array_merge($pages, $posts) as $file): ?>
        <?php $id = md5($file); $content = file_get_contents($file); ?>
        <section class="card" id="ed-<?= $id ?>">
            <h3><?= htmlspecialchars(basename($file)) ?></h3>
            <form method="post" action="?a=save">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                <input type="hidden" name="path" value="<?= htmlspecialchars($file) ?>">
                <textarea name="content" rows="18"><?= htmlspecialchars($content) ?></textarea>
                <p><button class="btn">Сохранить</button></p>
            </form>
        </section>
    <?php endforeach; ?>
</div>
</body>
</html>

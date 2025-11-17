<?php
use App\Core\Util;

$site = $settings['site'] ?? ['name' => 'Iron Gym', 'accent' => '#00FF00'];

$title = $meta['title'] ?? ($title ?? $site['name']);
$desc  = $meta['description'] ?? 'Iron Gym — тренировки, сила и выносливость. Первое занятие бесплатно.';
$base  = $base ?? Util::baseUrl();

if (is_array($title)) {
    $title = implode(' ', $title);
}
if (is_array($desc)) {
    $desc = implode(' ', $desc);
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= Util::e($title) ?></title>
    <meta name="description" content="<?= Util::e($desc) ?>">
    <link rel="stylesheet" href="<?= $base ?>/assets/style.css">
</head>
<body>
<header class="navbar">
    <div class="container bar">
        <div class="logo">
            <a href="<?= $base ?>/">
                <img src="<?= $base ?>/assets/media/logo.png" alt="Iron Gym" class="logo-img">
            </a>
        </div>
        <nav class="nav">
            <a href="<?= $base ?>/page/about">О нас</a>
            <a href="<?= $base ?>/page/schedule">Расписание</a>
            <a href="<?= $base ?>/page/pricing">Абонементы</a>
            <a href="<?= $base ?>/blog">Блог</a>
            <a href="<?= $base ?>/page/gym">Наш зал</a>
            <a href="<?= $base ?>/page/trainers">Тренеры</a>
            <a class="btn btn-login" href="<?= $base ?>/admin">Вход</a>
        </nav>
    </div>
</header>

<?= $content ?? '' ?>

<footer>
    <div class="container">
        <p>© <?= date('Y') ?> Iron Gym <a href="<?= $base ?>/sitemap.xml"></a></p>
    </div>
</footer>

<script src="<?= $base ?>/assets/app.js" defer></script>
</body>
</html>

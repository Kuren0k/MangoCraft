<?php
$csrf = $_SESSION[$this->settings['admin']['csrf_key']] ?? bin2hex(random_bytes(8));
$_SESSION[$this->settings['admin']['csrf_key']] = $csrf;
?>
<!doctype html>
<html lang="ru">
<meta charset="utf-8">
<link rel="stylesheet" href="../public/assets/style.css">
<body>
<div class="container">
    <div class="card login-card">
        <h2>Вход в админку Iron Gym</h2>
        <?php if (!empty($error)): ?><div class="notice"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" action="?a=login">
            <input type="hidden" name="csrf" value="<?= $csrf ?>">
            <label>Логин</label>
            <input name="login" required>
            <label>Пароль</label>
            <input type="password" name="password" required>
            <button class="btn">Войти</button>
        </form>
    </div>
</div>
</body>
</html>

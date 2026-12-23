<?php
session_start();
require __DIR__ . '/captcha_lib.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered = trim((string)($_POST['captcha'] ?? ''));
    $code = $_SESSION['captcha_code'] ?? '';

    if ($code !== '' && strcasecmp($entered, $code) === 0) {
        $message = 'Правильно';
    } else {
        $message = 'Неправильно';
    }

    unset($_SESSION['captcha_code']);
}

ensureCaptchaCode();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Регистрация</title>
</head>
<body>
    <h1>Регистрация</h1>
    <p><img src="captcha.php" alt="CAPTCHA"></p>
    <form method="post">
        <label for="captcha">Введите строку</label>
        <input type="text" id="captcha" name="captcha" autocomplete="off">
        <button type="submit">OK</button>
    </form>
    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
</body>
</html>

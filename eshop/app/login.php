<?php
$login = Cleaner::str($_POST['login'] ?? '');
$password = (string)($_POST['password'] ?? '');

$user = new User($login, $password, '');
$found = Eshop::userGet($user);

if ($found !== null && password_verify($password, $found->password)) {
    Eshop::logIn($found->login);
    header('Location: /admin');
    exit;
}

echo 'Неверный логин или пароль. <a href="/enter">Назад</a>';
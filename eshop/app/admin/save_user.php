<?php
$login = Cleaner::str($_POST['login'] ?? '');
$password = (string)($_POST['password'] ?? '');
$email = Cleaner::str($_POST['email'] ?? '');

if ($login === '' || $password === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Заполните все поля корректно. <a href="/admin/create_user">Назад</a>';
    return;
}

$user = new User($login, $password, $email);

if (Eshop::userCheck($user)) {
    echo 'Пользователь с таким логином уже существует. <a href="/admin/create_user">Назад</a>';
    return;
}

Eshop::userAdd($user);

header('Location: /admin/create_user');
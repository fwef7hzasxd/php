<?php
$customer = Cleaner::str($_POST['customer'] ?? '');
$email = Cleaner::str($_POST['email'] ?? '');
$phone = Cleaner::str($_POST['phone'] ?? '');
$address = Cleaner::str($_POST['address'] ?? '');

if ($customer === '' || $address === '' || $phone === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Заполните все поля, email должен быть корректным. <a href="/create_order">Назад</a>';
    return;
}

if (Basket::count() === 0) {
    echo 'Корзина пуста. <a href="/catalog">В каталог</a>';
    return;
}

$order = new Order();
$order->id = Basket::orderId();
$order->customer = $customer;
$order->email = $email;
$order->phone = $phone;
$order->address = $address;
$order->items = Basket::items();

Eshop::saveOrder($order);

echo 'Заказ №' . htmlspecialchars($order->id) . ' сохранён. <a href="/catalog">Вернуться в каталог</a>';
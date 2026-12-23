<?php
$title = Cleaner::str($_POST['title'] ?? '');
$author = Cleaner::str($_POST['author'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$pubyear = Cleaner::uint($_POST['pubyear'] ?? 0);

if ($title === '' || $author === '' || $price <= 0 || $pubyear < 1000) {
    echo 'Заполните все поля корректно. <a href="/admin/add_item_to_catalog">Назад</a>';
    return;
}

$book = new Book($title, $author, $price, $pubyear);
$id = Eshop::addItemToCatalog($book);

if ($id > 0) {
    header('Location: /admin/add_item_to_catalog');
    exit;
}

echo 'Не удалось добавить товар. <a href="/admin/add_item_to_catalog">Назад</a>';
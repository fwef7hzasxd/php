<h1>Поступившие заказы:</h1>
<a href='/admin'>Назад в админку</a>
<hr>
<?php
$orders = iterator_to_array(Eshop::getOrders(), false);
foreach ($orders as $order):
    $items = iterator_to_array(Eshop::getOrderedItems($order['order_id']), false);
?>
<h2>Заказ номер: <?= htmlspecialchars($order['order_id']) ?></h2>
<p><b>Заказчик</b>: <?= htmlspecialchars($order['customer']) ?></p>
<p><b>Email</b>: <?= htmlspecialchars($order['email']) ?></p>
<p><b>Телефон</b>: <?= htmlspecialchars($order['phone']) ?></p>
<p><b>Адрес доставки</b>: <?= htmlspecialchars($order['address']) ?></p>
<p><b>Дата размещения заказа</b>: <?= htmlspecialchars($order['created']) ?></p>

<h3>Купленные товары:</h3>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
</tr>
<?php
$orderTotal = 0;
$number = 0;
foreach ($items as $item):
    $number++;
    $orderTotal += $item['price'] * $item['quantity'];
?>
<tr>
	<td><?= $number ?></td>
	<td><?= htmlspecialchars($item['title']) ?></td>
	<td><?= htmlspecialchars($item['author']) ?></td>
	<td><?= (int)$item['pubyear'] ?></td>
	<td><?= htmlspecialchars($item['price']) ?></td>
	<td><?= (int)$item['quantity'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<p>Всего товаров в заказе на сумму: <b><?= htmlspecialchars($orderTotal) ?></b> руб.</p>
<hr>
<?php endforeach; ?>
<p>Вернуться в <a href='/catalog'>каталог</a></p>
<h1>Ваша корзина</h1>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
	<th>Удалить</th>
</tr>
<?php
$total = 0;
$number = 0;
foreach (Eshop::getItemsFromBasket() as $item):
    $number++;
    $total += $item['price'] * $item['quantity'];
?>
<tr>
	<td><?= $number ?></td>
	<td><?= htmlspecialchars($item['title']) ?></td>
	<td><?= htmlspecialchars($item['author']) ?></td>
	<td><?= (int)$item['pubyear'] ?></td>
	<td><?= htmlspecialchars($item['price']) ?></td>
	<td><?= (int)$item['quantity'] ?></td>
	<td>
		<form method="post" action="remove_item_from_basket">
			<input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
			<input type="submit" value="Удалить">
		</form>
	</td>
</tr>
<?php endforeach; ?>
</table>

<p>Всего товаров в корзине на сумму: <b><?= htmlspecialchars($total) ?></b> руб.</p>

<div style="text-align:center">
	<input type="button" value="Оформить заказ!"
                      onclick="location.href='/create_order'" />
</div>
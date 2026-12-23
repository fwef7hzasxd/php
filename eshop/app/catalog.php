<h1>Каталог товаров</h1>
<p class='admin'><a href='admin'>админка</a></p>
<p>Товаров в <a href='basket'>корзине</a>: <?= Basket::count() ?></p>
<table>
<tr>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>В корзину</th>
</tr>
<?php foreach (Eshop::getItemsFromCatalog() as $book): ?>
<tr>
	<td><?= htmlspecialchars($book['title']) ?></td>
	<td><?= htmlspecialchars($book['author']) ?></td>
	<td><?= (int)$book['pubyear'] ?></td>
	<td><?= htmlspecialchars($book['price']) ?></td>
	<td>
		<form method="post" action="add_item_to_basket">
			<input type="hidden" name="id" value="<?= (int)$book['id'] ?>">
			<input type="submit" value="В корзину">
		</form>
	</td>
</tr>
<?php endforeach; ?>
</table>
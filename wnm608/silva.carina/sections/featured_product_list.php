<?php

 $featuredProducts = makeQuery(makeConn(),"SELECT *
  FROM `products`
  WHERE `is_featured` = 1
  ORDER BY `date_created` DESC");

 //print_p($featuredProducts);

?>

<div class="grid gap">

	<?php foreach ($featuredProducts as $o): ?>


	<div class="col-xs-12 col-sm-6 col-md-4">
		<figure class="figure product product-overlay">
			<div class="product-media">

				<a href="product_item.php?id=<?= $o->id ?>"><img src="img/<?= $o->thumb_image_url ?>" alt=""></a>


				<form method="post" action="cart_actions.php?action=add-to-cart">
				    <input type="hidden" name="product-id" value="<?= $o->id ?>">
				    <input type="hidden" name="product-amount" value="1">
				    <input type="hidden" name="product-size" value="<?= htmlspecialchars($o->size) ?>">
				    <button type="submit" class="form-button add-to-cart">Add to cart</button>
				</form>
			</div>
			<figcaption>
				<div class="caption-body">
					<h4>

						<a href="product_item.php?id=<?=$o->id?>"><?= htmlspecialchars($o->title) ?></a>

					</h4>
					<small class="form-text-helper"><?= htmlspecialchars($o->category) ?></small>
					<div class="product-small"><span class="product-size-oz"><?= htmlspecialchars($o->size) ?></span><span class="product-price"><?= htmlspecialchars($o->price) ?></span></div>
				</div>
			</figcaption>
		</figure>
	</div>

	<?php endforeach; ?>

</div>
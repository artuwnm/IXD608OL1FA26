<?php

include_once "lib/php/functions.php";
include_once "parts/templates.php";

$cart = getCart();

//$cart = makeQuery(makeConn(),"SELECT * FROM `products` WHERE `id` IN (4,7,10)");

$cart_items = getCartItems();

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>HYGGE - Cart</title>

	<?php include "parts/meta.php"; ?>
</head>
<body>

	<?php include "parts/navbar.php"; ?>

	<div class="container">
		<div class="card soft">
		<h2>In Your Cart</h2>

		<?php

		if(count($cart)) {
			?>
			<div class="grid gap">
				<div class="col-xs-12 col-md-8">
					<div class="card soft">
						<?= array_reduce($cart_items,'cartListTemplate') ?>
					</div>
				</div>

				<div class="col-xs-12 col-md-4">
					<div class="card soft flat">
						<?= cartTotals() ?>


						<div class="form-control">
					
				<a href="product_checkout.php" class="form-button" style="width: 90%; display: block; margin: 12px auto;">Checkout</a>

					<p><a href="product_list.php" style="display: inline-block; margin: 0 12px 12px;">Continue Shopping</a></p>
				</div>
		
		

					<?php
					} else {
						?>
				<div class="card soft">
					<p>No items in cart</p>
				</div>

				<h3>Other Recommendations</h3>
				<?php recommendedAnything(6); ?>
					<?php
					}
					?>
				</div>

				
			</div>
		</div>
	</div>
</div>

</body>
</html>
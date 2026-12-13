<?php

include_once "lib/php/functions.php";
include_once "parts/templates.php";

//$cart = makeQuery(makeConn(),"SELECT * FROM `products` WHERE `id` IN(4,7,10)");

//$cart_product = cartItemById($_GET['id']);

$cart_items = getCartItems();
$cart = getCart();

//print_p($product);


?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Cart</title>

	<?php include "parts/meta.php"; ?>

	<style>
@import url('https://fonts.googleapis.com/css2?family=Antic+Didone&family=Luckiest+Guy&family=Satisfy&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Antic+Didone&family=Luckiest+Guy&family=Satisfy&family=Tangerine:wght@400;700&display=swap');
</style>
	
</head>
<body>

	<?php include "parts/navbar.php"; ?>

	<div class="container">
		<div class="card soft">
			<h1>Your Shopping Cart</h1>
		</div>
		<?php

		if(count($cart)) {
			?>
			<div class="grid gap">
				<div class="col-6">
					<div class="card soft">
						<?= array_reduce($cart_items,'cartListTemplate') ?>
					</div>
				</div>

				<div class="col-6">
					<div class="card soft flat">
						<?= cartTotals() ?>
					<div class="card-section">
            			<a href="checkout.php" class="form-button">Checkout</a>
        				</div>			
					</div>
				</div>
			</div>
			<?php
		} else { 
			?>
			<div class="card soft"> 
				<h3>No Items in Cart</h3>
			</div>
			<?php
		}
		?>
            		<a href="product_list.php">Continue Shopping</a>

            		<a href="checkout.php">Proceed to Checkout</a>
    </div>
    <?php include "parts/footer.php"; ?>

</body>
</html>
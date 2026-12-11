<?php

include_once "lib/php/functions.php";

resetCart();
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>HYGGE - Confirmation</title>

	<?php include "parts/meta.php"; ?>
</head>
<body>

	<?php include "parts/navbar.php"; ?>

	<div class="container">
		<div class="card soft">
			<h2>Thank you for your order!</h2>
			<p>Your sample order is complete.</p>
			<p>This is a class project. No payment or real order has been processed.</p>
			<div class="form-control">
				<a href="product_list.php" class="form-button">Continue Shopping</a>
			</div>
		</div>
	</div>

</body>
</html>
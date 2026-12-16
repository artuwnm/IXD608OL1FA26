<?php

include_once "lib/php/functions.php";

$cart_items = getCartItems();

if (!$cart_items) { header("location:index.php"); exit; }

$cart_total  = array_reduce($cart_items, function($r,$o) { return $r + $o->total; }, 0);
$shipping    = 10.50;
$tax         = $cart_total * 0.081;
$order_total = $cart_total + $shipping + $tax;

clearCart();

?><!DOCTYPE html>
<html lang="en">
<head>

	<title>Confirmation</title>
	<?php include "sections/meta.php"; ?>

</head>

<body>

	<?php include "sections/navbar.php"; ?>

	<div style="height: 3em;"></div>

	<div class="container">

		<div class="grid gap">

			<div class="col-xs-12 display-flex flex-column flex-align-center">
				<h2>Thank you for your order.</h2>
				<p>Thank you for supporting Clay &amp; Coil.</p>
			</div>

			<div class="col-xs-12">
				<div class="card soft">

					<div class="card-section">
						<h3>Order Summary</h3>
					</div>

					<?php foreach ($cart_items as $item) { ?>
						<div class="card-section">
							<div class="grid gap flex-align-center">
								<div class="col-xs-3 col-md-2">
									<figure class="figure ratio-4-5">
										<img src="img/<?= htmlspecialchars($item->thumb_image_url) ?>" alt="<?= htmlspecialchars($item->title) ?>">
									</figure>
								</div>
								<div class="col-xs-9 col-md-10 display-flex flex-align-center">
									<div class="flex-stretch">
										<strong><?= htmlspecialchars($item->title) ?></strong>
										<div><small><?= htmlspecialchars($item->size) ?> &middot; Qty: <?= (int)$item->amount ?></small></div>
									</div>
									<div class="flex-none"><strong>$<?= number_format($item->total, 2) ?></strong></div>
								</div>
							</div>
						</div>
					<?php } ?>

					<div class="card-section display-flex">
						<div class="flex-stretch"><strong>Sub Total</strong></div>
						<div class="flex-none">$<?= number_format($cart_total, 2) ?></div>
					</div>
					<div class="card-section display-flex">
						<div class="flex-stretch"><strong>Shipping</strong></div>
						<div class="flex-none">$<?= number_format($shipping, 2) ?></div>
					</div>
					<div class="card-section display-flex">
						<div class="flex-stretch"><strong>Tax</strong></div>
						<div class="flex-none">$<?= number_format($tax, 2) ?></div>
					</div>
					<div class="card-section display-flex">
						<div class="flex-stretch"><strong>Total</strong></div>
						<div class="flex-none"><strong>$<?= number_format($order_total, 2) ?></strong></div>
					</div>

				</div>
			</div>

			<div class="col-xs-12 col-md-6">
				<div class="card soft">
					<div class="card-section">
						<h4>Shipping to</h4>
						<p>
							<?= htmlspecialchars($_POST['first-name'] ?? '') ?> <?= htmlspecialchars($_POST['last-name'] ?? '') ?><br>
							<?= htmlspecialchars($_POST['address-street'] ?? '') ?><br>
							<?php if (!empty($_POST['address-apartment'])) { ?>
								<?= htmlspecialchars($_POST['address-apartment']) ?><br>
							<?php } ?>
							<?= htmlspecialchars($_POST['address-city'] ?? '') ?>, <?= htmlspecialchars($_POST['address-state'] ?? '') ?> <?= htmlspecialchars($_POST['address-zip'] ?? '') ?>
						</p>
					</div>
				</div>
			</div>
			<div class="col-xs-12 col-md-6">
				<div class="card soft">
					<div class="card-section">
						<h4>Contact</h4>
						<p><?= htmlspecialchars($_POST['email'] ?? '') ?></p>
					</div>
				</div>
			</div>

			<div class="col-xs-12 display-flex flex-column flex-align-center">
				<h3>You may also like</h3>
			</div>

			<div class="col-xs-12">
				<?php include "sections/featured_product_list.php"; ?>
			</div>

			<div class="col-xs-12">
				<div class="card flat">
					<a href="index.php" class="form-button">Back to home</a>
				</div>
			</div>
		</div>
	</div>

	
	<?php include "sections/footbar.php"; ?>

</body>
</html>
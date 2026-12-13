<?php
include "lib/php/functions.php";

$page_title = "Order Confirmed";

$order = null;
$methods = shippingMethods();
$countries = ["United States", "Canada", "Mexico"];
$items = getCartItems();

if (count($_POST) > 0 && count($items) > 0) {
	$method = "standard";
	if (isset($_POST["shipping"]) && isset($methods[$_POST["shipping"]])) {
		$method = $_POST["shipping"];
	}
	$country = "United States";
	if (isset($_POST["country"]) && in_array($_POST["country"], $countries)) {
		$country = $_POST["country"];
	}

	$order = (object)[
		"number" => "FF-" . rand(10000, 99999),
		"email" => isset($_POST["email"]) ? $_POST["email"] : "",
		"country" => $country,
		"arrival" => "In " . $methods[$method]->days . " days",
		"items" => $items,
		"totals" => getTotals($items, $methods[$method]->cost)
	];

	$_SESSION["last_order"] = $order;
	clearCart();
} else if (isset($_SESSION["last_order"])) {
	$order = $_SESSION["last_order"];
}
?><!DOCTYPE html>
<html lang="en">
<head>
	<?php include "parts/head.php" ?>
</head>
<body>

	<?php include "parts/header.php" ?>

	<div class="container confirmation-page">

		<?php if (!$order) { ?>

			<div class="empty-cart">
				<h2>Nothing to confirm yet.</h2>
				<p>Your order will show up here once you place it.</p>
				<a href="product_list.php" class="button">Browse the collection</a>
			</div>

		<?php } else { ?>

		<section class="confirmation-hero">
			<span class="confirmation-check"><img src="img/icons/confirmed.svg" alt="" width="28" height="28"></span>
			<p class="eyebrow">Order confirmed</p>
			<h1>Your order is in.</h1>
			<?php if ($order->email != "") { ?>
				<p>Thank you for bringing a piece of the world home. A confirmation has been sent to <?php echo htmlspecialchars($order->email) ?>.</p>
			<?php } ?>
		</section>

		<section class="order-card">
			<div class="grid order-facts">
				<div class="col-xs-6 col-md-3"><span>Order number</span><strong><?php echo $order->number ?></strong></div>
				<div class="col-xs-6 col-md-3"><span>Estimated arrival</span><strong><?php echo $order->arrival ?></strong></div>
				<div class="col-xs-6 col-md-3"><span>Order total</span><strong><?php echo money($order->totals->total) ?></strong></div>
				<div class="col-xs-6 col-md-3"><span>Delivering to</span><strong><?php echo htmlspecialchars($order->country) ?></strong></div>
			</div>

			<div class="order-progress">
				<p class="eyebrow">Order progress</p>
				<div class="progress-heading">
					<h2>Preparing your objects</h2>
					<span>Step 1 of 3</span>
				</div>
				<div class="progress"><div class="progress-bar"></div></div>
				<div class="progress-labels">
					<strong>Order confirmed</strong>
					<span>In transit</span>
					<span>Delivered</span>
				</div>
			</div>

			<?php
			// add up how many objects are in the order
			$item_count = 0;
			foreach ($order->items as $item) {
				$item_count += $item->amount;
			}
			?>
			<div class="order-items">
				<div class="order-items-heading">
					<h2>Items in your order</h2>
					<span><?php echo $item_count ?> <?php echo $item_count == 1 ? "item" : "items" ?></span>
				</div>
				<div>
					<?php foreach ($order->items as $item) { ?>
						<div class="order-item-row">
							<img src="<?php echo htmlspecialchars($item->product->image) ?>" alt="<?php echo htmlspecialchars($item->product->name) ?>">
							<div class="order-item-details flex-stretch">
								<strong><?php echo htmlspecialchars($item->product->name) ?></strong>
								<span><?php echo htmlspecialchars($item->product->origin) ?></span>
								<small><?php echo count($item->choices) > 0 ? choicesText($item->choices) . " &middot; " : "" ?>Qty <?php echo $item->amount ?></small>
							</div>
							<strong class="order-item-total"><?php echo money($item->total) ?></strong>
						</div>
					<?php } ?>
				</div>
			</div>

			<div class="confirmation-actions">
				<a href="product_list.php" class="button">Continue shopping</a>
				<a href="about.php#shipping" class="text-link">Track shipment <?php echo arrowIcon() ?></a>
			</div>
		</section>

		<?php showRecommendations(array_map(function($item) { return $item->product; }, $order->items)) ?>

		<?php } ?>
	</div>

	<?php include "parts/footer.php" ?>

</body>
</html>

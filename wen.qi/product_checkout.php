<?php
include "lib/php/functions.php";

$items = getCartItems();
if (count($items) == 0) {
	header("Location: product_cart.php");
	exit;
}

$totals = getTotals($items);
$methods = shippingMethods();
$page_title = "Checkout";
?><!DOCTYPE html>
<html lang="en">
<head>
	<?php include "parts/head.php" ?>
</head>
<body>

	<?php include "parts/header.php" ?>

	<div class="container checkout-page">
		<p class="back-link"><a href="product_cart.php">&larr; Back to shopping bag</a></p>
		<h1 class="page-title">Checkout</h1>

		<form action="product_confirmation.php" method="post">
			<div class="grid gap md-large">
				<div class="col-xs-12 col-lg-8">

					<section class="form-section">
						<h2>Contact</h2>
						<label class="field"><span>Email address</span><input type="email" id="email" name="email" placeholder="you@example.com" autocomplete="email" required></label>
					</section>

					<section class="form-section">
						<h2>Shipping address</h2>
						<label class="field"><span>First name</span><input type="text" id="first_name" name="first_name" placeholder="First name" autocomplete="given-name" required></label>
						<label class="field"><span>Last name</span><input type="text" id="last_name" name="last_name" placeholder="Last name" autocomplete="family-name" required></label>
						<label class="field"><span>Street address</span><input type="text" id="street" name="street" placeholder="Street and number" autocomplete="street-address" required></label>
						<label class="field"><span>City</span><input type="text" id="city" name="city" placeholder="City" autocomplete="address-level2" required></label>
						<label class="field"><span>State</span><input type="text" id="state" name="state" placeholder="State" autocomplete="address-level1" required></label>
						<label class="field"><span>ZIP code</span><input type="text" id="zip" name="zip" placeholder="ZIP code" autocomplete="postal-code" required></label>
						<label class="field">
							<span>Country</span>
							<select id="country" name="country">
								<option>United States</option>
								<option>Canada</option>
								<option>Mexico</option>
							</select>
						</label>

						<fieldset class="shipping-method">
							<legend>Shipping method</legend>
							<?php foreach ($methods as $value => $method) { ?>
								<label class="shipping-option">
									<input type="radio" name="shipping" value="<?php echo $value ?>" data-cost="<?php echo $method->cost ?>" <?php echo $value == "standard" ? "checked" : "" ?>>
									<span class="flex-stretch"><strong><?php echo $method->name ?></strong><small>Arrives in <?php echo $method->days ?> days</small></span>
									<strong><?php echo $method->cost == 0 ? "Free" : money($method->cost) . ".00" ?></strong>
								</label>
							<?php } ?>
						</fieldset>
					</section>

					<section class="form-section">
						<h2>Payment</h2>
						<!-- no name on these inputs, so the card details are never sent anywhere -->
						<label class="field"><span>Card number</span><input type="text" id="card" inputmode="numeric" placeholder="1234 5678 9012 3456" required></label>
						<label class="field"><span>Expiration</span><input type="text" id="expiry" placeholder="MM / YY" required></label>
						<label class="field"><span>Security code</span><input type="text" id="cvc" inputmode="numeric" placeholder="CVC" required></label>
					</section>
				</div>

				<div class="col-xs-12 col-lg-4">
					<aside class="summary-card" id="summary" data-subtotal="<?php echo $totals->subtotal ?>" data-tax="<?php echo $totals->tax ?>">
						<div class="summary-heading">
							<h2>Order summary</h2>
							<strong><?php echo cartCount() ?> <?php echo cartCount() == 1 ? "item" : "items" ?></strong>
						</div>
						<?php foreach ($items as $item) { ?>
							<div class="summary-product">
								<img src="<?php echo htmlspecialchars($item->product->image) ?>" alt="<?php echo htmlspecialchars($item->product->name) ?>">
								<div class="flex-stretch">
									<strong><?php echo htmlspecialchars($item->product->name) ?></strong>
									<span><?php echo count($item->choices) > 0 ? choicesText($item->choices) . " &middot; " : "" ?>Qty <?php echo $item->amount ?></span>
								</div>
								<strong><?php echo money($item->total) ?></strong>
							</div>
						<?php } ?>
						<div class="purchase-totals">
							<div><span>Subtotal</span><span><?php echo money($totals->subtotal) ?></span></div>
							<div><span>Shipping</span><span id="shipping">Complimentary</span></div>
							<div><span>Tax</span><span><?php echo money($totals->tax) ?></span></div>
							<div class="purchase-total"><span>Total</span><strong id="total"><?php echo money($totals->total) ?></strong></div>
						</div>
						<button type="submit" class="form-button primary button-split"><span>Place order</span><?php echo arrowIcon() ?></button>
						<p class="secure-note"><img src="img/icons/confirmed.svg" alt="" width="16" height="16">Secure payment &middot; 30-day returns</p>
					</aside>
				</div>
			</div>
		</form>
	</div>

	<?php include "parts/footer.php" ?>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="js/checkout.js?v=<?php echo filemtime("js/checkout.js") ?>"></script>
</body>
</html>

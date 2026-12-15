<?php
include_once "admin/function.php";

// -/+ CHANGE QUANTITY
if (isset($_POST['cart_qty'])) {
	[$id, $packaging, $qty] = array_pad(explode("|", $_POST['cart_qty'], 3), 3, "");
	if (intval($qty) <= 0) {
		removeFromCart(intval($id), $packaging);
	} else {
		updateCartItem(intval($id), min(10, intval($qty)), $packaging);
	}
	header("Location: cart-review.php");
	exit;
}

// REMOVE ITEM
if (isset($_GET['remove'])) {
	removeFromCart(intval($_GET['remove']), $_GET['packaging'] ?? "");
	header("Location: cart-review.php");
	exit;
}

$products = getCartItems();
$totals   = cartTotals($products);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Cart | matchacart.</title>
	<?php include "parts/meta.php"; ?>
</head>
<body>
	<?php include "parts/navbar.php"; ?>

	<div class="container cart">
		<h1 class="cart-title">Cart</h1>

		<?php if (empty($products)): ?>

			<p>Your cart is empty.</p>
			<a href="product_list.php" class="cart-checkout">Shop Matcha</a>

		<?php else: ?>

			<div class="cart-row cart-head">
				<span>Product</span>
				<span>Quantity</span>
				<span class="cart-right">Total</span>
			</div>

			<?php foreach ($products as $product): ?>
			<?php
				$id  = intval($product->id);
				$qty = intval($product->amount);
				$key = $id . "|" . e($product->packaging);
			?>
			<div class="cart-row cart-item">
				<div class="cart-product">
					<img class="cart-image" src="img/<?= e($product->thumbnail) ?>" alt="<?= e($product->name) ?>">
					<div>
						<h3 class="cart-name"><?= e($product->name) ?></h3>
						<?php if ($product->packaging): ?>
							<p class="cart-price"><?= e(ucfirst($product->packaging)) ?></p>
						<?php endif; ?>
						<p class="cart-price">$<?= number_format($product->price, 2) ?></p>
						<a class="cart-remove" href="cart-review.php?remove=<?= $id ?>&amp;packaging=<?= urlencode($product->packaging) ?>">Remove</a>
					</div>
				</div>

				<form method="post" action="cart-review.php" class="qty">
					<button type="submit" name="cart_qty" value="<?= $key ?>|<?= $qty - 1 ?>"
						class="qty-btn" aria-label="Decrease quantity of <?= e($product->name) ?>">−</button>

					<span class="qty-num" aria-live="polite"><?= $qty ?></span>

					<button type="submit" name="cart_qty" value="<?= $key ?>|<?= $qty + 1 ?>"
						class="qty-btn" aria-label="Increase quantity of <?= e($product->name) ?>"
						<?= $qty >= 10 ? "disabled" : "" ?>>+</button>
				</form>

				<p class="cart-right">$<?= number_format($product->total, 2) ?></p>
			</div>
			<?php endforeach; ?>

			<form method="post" action="product-checkout.php" class="cart-footer">
				<div class="cart-note">
					<label for="note" class="cart-small">Add order note</label>
					<textarea id="note" name="note" rows="5"></textarea>
				</div>

				<div class="cart-summary">
					<p>Total $<?= number_format($totals->total, 2) ?></p>
					<p class="cart-small">Taxes and shipping calculated at checkout</p>

					<button type="submit" class="cart-checkout">Checkout</button>
				</div>
			</form>

		<?php endif; ?>
	</div>

	<?php include "parts/footer.php"; ?>
</body>
</html>
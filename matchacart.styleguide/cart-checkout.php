<?php
include_once "admin/function.php";

// CHANGE QUANTITY
if (isset($_POST['id'], $_POST['quantity'])) {
	updateCartItem(intval($_POST['id']), intval($_POST['quantity']), $_POST['packaging'] ?? "");
	header("Location: cart-checkout.php");
	exit;
}

// REMOVE
if (isset($_GET['remove'])) {
	removeFromCart(intval($_GET['remove']), $_GET['packaging'] ?? "");
	header("Location: cart-checkout.php");
	exit;
}

// PRODUCTS IN CART + TOTAL
$products = getCartItems();
$total = 0;
foreach ($products as $p) {
	$total += $p->total;
}

// PRODUCT JUST ADDED
$added = null;
if (isset($_GET['added'])) {
	$addedId = intval($_GET['added']);
	foreach ($products as $p) {
		if ($p->id == $addedId) {
			$added = $p;
			break;
		}
	}
}

// QUANTITY 0 = Remove, 1–10
$qtyOptions = [0 => "Remove"];
for ($i = 1; $i <= 10; $i++) $qtyOptions[$i] = $i;
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Your Cart | matchacart.</title>
	<?php include "parts/meta.php"; ?>
</head>
<body>
	<?php include "parts/navbar.php"; ?>

	<div class="container">
		<div class="card">
			<h2>Cart</h2>

			<?php if ($added): ?>
				<p class="cart-added">You added <?= e($added->name) ?> to your cart.</p>
			<?php endif; ?>

			<?php if (empty($products)): ?>

				<p>Your cart is empty.</p>

			<?php else: ?>

				<?php foreach ($products as $product): ?>
					<?php $selectId = "qty-" . intval($product->id) . "-" . preg_replace('/[^a-z0-9]/i', '', $product->packaging); ?>
					<div class="order-item">
						<div class="profile-small">
							<img src="img/<?= e($product->thumbnail) ?>" alt="<?= e($product->name) ?>">
						</div>

						<div class="order-item-info">
							<h3 class="product-detail-name"><?= e($product->name) ?></h3>

							<?php if ($product->packaging): ?>
								<p class="product-detail-desc">Packaging: <?= e(ucfirst($product->packaging)) ?></p>
							<?php endif; ?>
							<p class="product-detail-price">Price $<?= number_format($product->price, 2) ?></p>

							<form method="post" action="cart-checkout.php">
								<input type="hidden" name="id" value="<?= intval($product->id) ?>">
								<input type="hidden" name="packaging" value="<?= e($product->packaging) ?>">

								<label for="<?= $selectId ?>" class="option-label">Quantity</label>
								<select name="quantity" id="<?= $selectId ?>" class="option-select" onchange="this.form.submit()">
									<?php foreach ($qtyOptions as $value => $label): ?>
										<option value="<?= $value ?>" <?= $value == $product->amount ? "selected" : "" ?>><?= $label ?></option>
									<?php endforeach; ?>
								</select>
							</form>

							<p>Subtotal: $<?= number_format($product->total, 2) ?></p>
							<a href="cart-checkout.php?remove=<?= intval($product->id) ?>&amp;packaging=<?= urlencode($product->packaging) ?>">Remove</a>
						</div>
					</div>
				<?php endforeach; ?>

				<h3>Total: $<?= number_format($total, 2) ?></h3>

				<a href="cart-review.php" class="form-button">Continue to Checkout</a>

			<?php endif; ?>

			<a href="product_list.php" class="form-button">Continue Shopping</a>
		</div>
	</div>

	<?php include "parts/footer.php"; ?>
</body>
</html>

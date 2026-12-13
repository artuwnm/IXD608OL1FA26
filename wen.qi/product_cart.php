<?php
include "lib/php/functions.php";

$items = getCartItems();

$totals = getTotals($items);

$page_title = "Shopping bag";
?><!DOCTYPE html>
<html lang="en">
<head>
	<?php include "parts/head.php" ?>
</head>
<body>

	<?php include "parts/header.php" ?>

	<div class="container cart-page">
		<div class="cart-title">
			<h1>Shopping bag <?php if (count($items) > 0) { ?><small><?php echo cartCount() ?> <?php echo cartCount() == 1 ? "item" : "items" ?></small><?php } ?></h1>
		</div>

		<?php showMessage() ?>

		<?php if (count($items) == 0) { ?>

			<div class="empty-cart">
				<h2>Your bag is waiting for a story.</h2>
				<p>Explore objects shaped by remarkable places and hands.</p>
				<a href="product_list.php" class="button">Browse the collection</a>
			</div>

		<?php } else { ?>

		<div class="grid gap md-large cart-grid">
			<div class="col-xs-12 col-lg-8">
				<?php foreach ($items as $item) { ?>
					<?php $product = $item->product ?>
					<div class="cart-item">
						<a href="product_item.php?id=<?php echo $product->id ?>"><img src="<?php echo htmlspecialchars($product->image) ?>" alt="<?php echo htmlspecialchars($product->name) ?>"></a>
						<div class="flex-stretch">
							<p class="eyebrow"><?php echo htmlspecialchars($product->origin) ?></p>
							<h4><a href="product_item.php?id=<?php echo $product->id ?>"><?php echo htmlspecialchars($product->name) ?></a></h4>
							<p class="supporting">
								<?php if (count($item->choices) > 0) { ?>
									<?php echo choicesText($item->choices) ?>
								<?php } else { ?>
									Finish: <?php echo htmlspecialchars($product->finish) ?>
								<?php } ?>
							</p>
							<div class="display-flex flex-align-center">
								<form action="product_actions.php?action=update-amount" method="post" class="stepper">
									<input type="hidden" name="key" value="<?php echo $item->key ?>">
									<button type="submit" name="amount" value="<?php echo $item->amount - 1 ?>" aria-label="Fewer" <?php echo $item->amount <= 1 ? "disabled" : "" ?>>&minus;</button>
									<span><?php echo $item->amount ?></span>
									<button type="submit" name="amount" value="<?php echo $item->amount + 1 ?>" aria-label="More" <?php echo amountLeft($product, $item->key) <= $item->amount ? "disabled" : "" ?>>+</button>
								</form>
								<form action="product_actions.php?action=delete-item" method="post">
									<input type="hidden" name="key" value="<?php echo $item->key ?>">
									<button type="submit" class="link-button link-underline">Remove</button>
								</form>
							</div>
						</div>
						<div class="price"><?php echo money($item->total) ?></div>
					</div>
				<?php } ?>
			</div>
			<div class="col-xs-12 col-lg-4">
				<div class="summary-card">
					<div class="summary-heading">
						<h2>Order summary</h2>
						<strong><?php echo cartCount() ?> <?php echo cartCount() == 1 ? "item" : "items" ?></strong>
					</div>
					<table class="table">
						<tbody>
							<tr><td>Subtotal</td><td><?php echo money($totals->subtotal) ?></td></tr>
							<tr><td>Shipping</td><td>Free</td></tr>
							<tr><td>Estimated tax</td><td><?php echo money($totals->tax) ?></td></tr>
							<tr class="total"><td>Estimated total</td><td><strong><?php echo money($totals->total) ?></strong></td></tr>
						</tbody>
					</table>
					<div class="form-control">
						<a href="product_checkout.php" class="form-button primary"><span>Continue to checkout</span><?php echo arrowIcon() ?></a>
					</div>
					<p class="secure-note"><img src="img/icons/confirmed.svg" alt="" width="16" height="16">Secure checkout &middot; 30-day returns</p>
				</div>
			</div>
		</div>

		<?php showRecommendations(array_map(function($item) { return $item->product; }, $items)) ?>

		<?php } ?>
	</div>

	<?php include "parts/footer.php" ?>

</body>
</html>

<?php
include "lib/php/functions.php";

// Find the product for ?id= (null if there isn't one)
$product = getProductFromUrl();

if ($product) {
	$page_title = $product->name;

	// the photos column holds file names separated by commas, main photo first
	$images = explode(",", $product->images);

	$options = getOptions($product);
	$most = min($product->stock, 10);
} else {
	$page_title = "Not found";
}
?><!DOCTYPE html>
<html lang="en">
<head>
	<?php include "parts/head.php" ?>
</head>
<body>

	<?php include "parts/header.php" ?>

	<div class="container product-page">
		<p class="back-link"><a href="product_list.php">&larr; Back to collection</a></p>

		<?php showMessage() ?>

		<?php if (!$product) { ?>

			<h2>Sorry, we couldn't find that object.</h2>
			<p><a href="product_list.php">Browse the collection &rsaquo;</a></p>

		<?php } else { ?>

		<div class="grid gap md-large">
			<div class="col-xs-12 col-lg-7">
				<figure class="figure product item-photo">
					<img id="gallery-big" src="<?php echo htmlspecialchars($images[0]) ?>" alt="<?php echo htmlspecialchars($product->name) ?>">
				</figure>
				<?php if (count($images) > 1) { ?>
					<div class="grid gap gallery-thumbs">
						<?php foreach (array_slice($images, 1) as $i => $image) { ?>
							<img class="thumb col-xs-6" src="<?php echo htmlspecialchars($image) ?>" alt="Photo <?php echo $i + 2 ?> of <?php echo htmlspecialchars($product->name) ?>">
						<?php } ?>
					</div>
				<?php } ?>
			</div>
			<div class="col-xs-12 col-lg-5 detail-copy">
				<p class="eyebrow"><?php echo htmlspecialchars($product->origin) ?> &middot; <?php echo htmlspecialchars($product->craft) ?></p>
				<h1 class="detail-title"><?php echo htmlspecialchars($product->name) ?></h1>
				<p class="detail-price"><?php echo money($product->price) ?></p>
				<p class="detail-description"><?php echo nl2br(htmlspecialchars($product->description)) ?></p>
				<div class="detail-option">
					<strong>Finish</strong>
					<span><?php echo htmlspecialchars($product->finish) ?></span>
				</div>

				<?php if ($product->stock > 0) { ?>
					<form action="product_actions.php?action=add-to-cart" method="post">
						<input type="hidden" name="id" value="<?php echo $product->id ?>">

						<?php foreach ($options as $option) { ?>
							<div class="form-control">
								<span class="form-label"><?php echo htmlspecialchars($option->name) ?></span>
								<div class="option-choices">
									<?php foreach ($option->values as $i => $value) { ?>
										<label>
											<input type="radio" name="options[<?php echo htmlspecialchars($option->name) ?>]" value="<?php echo htmlspecialchars($value) ?>" <?php echo $i == 0 ? "checked" : "" ?>>
											<span><?php echo htmlspecialchars($value) ?></span>
										</label>
									<?php } ?>
								</div>
							</div>
						<?php } ?>

						<div class="form-control">
							<label class="form-label" for="amount">Quantity</label>
							<div class="form-select">
								<select id="amount" name="amount">
									<?php for ($n = 1; $n <= $most; $n++) { ?>
										<option><?php echo $n ?></option>
									<?php } ?>
								</select>
							</div>
						</div>

						<div class="form-control">
							<button type="submit" class="form-button primary button-split"><span>Add to cart</span><span><?php echo money($product->price) ?></span></button>
						</div>
					</form>
				<?php } else { ?>
					<p><span class="form-button primary button-split disabled"><span>Sold out</span></span></p>
				<?php } ?>

				<details class="details" open>
					<summary>Story &amp; origin</summary>
					<p>Made in <?php echo htmlspecialchars($product->origin) ?> using <?php echo htmlspecialchars(strtolower($product->material)) ?> and the craft of <?php echo htmlspecialchars(strtolower($product->craft)) ?>.</p>
				</details>
				<details class="details">
					<summary>Dimensions &amp; care</summary>
					<p>Wipe clean with a soft, dry cloth. Each piece is handmade, so sizes vary slightly.</p>
				</details>
				<details class="details">
					<summary>Shipping &amp; returns</summary>
					<p>Ships in 2&ndash;4 days. Returns accepted within 30 days.</p>
				</details>
			</div>
		</div>

		<?php showRecommendations([$product]) ?>

		<?php } ?>
	</div>

	<?php include "parts/footer.php" ?>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="js/gallery.js?v=<?php echo filemtime("js/gallery.js") ?>"></script>
</body>
</html>

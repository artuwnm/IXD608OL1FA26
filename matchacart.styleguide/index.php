<?php
include_once "admin/function.php";       
include_once "parts/product_cards.php";  

$recommended = array_slice(getProducts('featured', 'recent', ''), 0, 4);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Home</title>

	<?php include "parts/meta.php"; ?>
	<script src="lib/favorites.js" defer></script>
</head>
<body>

	<?php include "parts/navbar.php"; ?>

	<section class="hero">
		<div class="container">
			<div class="hero-content">
				<h3 class="hero-title">The Matcha Tradition</h3>
				<p class="hero-text">We exist to honor matcha as a craft — grown with care, stone-ground with patience, and brought to you in its many forms. From ceremonial-grade powders meant to be whisked and savored slowly, to culinary grades suited for baking and creation, our selection reflects a deep respect for tradition alongside room for everyday exploration.</p>
				<a href="product_list.php" class="hero-btn">Shop Now</a>
			</div>
		</div>
	</section>

	<?php if (count($recommended)): ?>
	<section class="container">
		<h2>Recommended Products</h2>

		<div class="product-grid">
			<?php foreach ($recommended as $product) echo productCard($product); ?>
		</div>
	</section>
	<?php endif; ?>

	<div class="footer">
		<div class="container" id="responsivegrid">
			<div class="card soft">
				<div class="grid">
					<div class="col-xs-12 col-md-4 xl-2">FAQ</div>
					<div class="col-xs-12 col-md-4 xl-2">Contact</div>
					<div class="col-xs-12 col-md-4 xl-2">Instagram</div>
					<div class="col-xs-12 col-md-4 xl-2">Support & Inquiries</div>
					<div class="col-xs-12 col-md-4 xl-2">
						<form>
							<div class="form-control">
								<label class="form-label">Subscribe</label>
								<input type="text" placeholder="Email" class="form-input">
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

</body>
</html>
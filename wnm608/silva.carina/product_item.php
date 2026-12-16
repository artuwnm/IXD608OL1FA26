<?php

include_once "lib/php/functions.php";

$products = makeQuery(
    makeConn(),
    "SELECT * FROM `products` WHERE `id`=".(int)$_GET['id']
);

if (empty($products)) {
	http_response_code(404);
}

$product = $products[0] ?? null;

// print_p($product);

if (!empty($product)) {
   $images = explode (",", $product->images); 
   $image_elements = array_reduce($images, function($r,$o){
       return $r."<img src='img/$o'>";
   }, "");
}

?><!DOCTYPE html>
<html lang="en">
<head>
	<title><?= $product->title ?></title>

	<?php include "sections/meta.php"; ?>

	<script src="js/product_thumbnails.js"></script>
	<script src="js/product_zoom.js"></script>

</head>

<body>

	<?php include "sections/navbar.php"; ?>

	<div class="container">

		<?php if (!empty($product)): ?>
		    <div class="card">
		    	<div class="grid gap">
		    		<div class="col-xs-3 col-md-1">
		    		    <div class="images-thumbs product-thumbnails figure ratio-1-1">
		    		        <img src="img/<?= $product->thumb_image_url ?>" alt="<?= htmlspecialchars($product->title) ?>">
		    		        <?= $image_elements ?>
		    		    </div>
		    		</div>
		    		<div class="col-xs-9 col-md-6">
		    		    <figure class="figure ratio-4-5 images-main">
		    		        <?php if (trim($product->badge ?? '') !== '') { ?>
		    		            <span class="product-badge"><?= htmlspecialchars($product->badge) ?></span>
		    		        <?php } ?>
		    		        <img src="img/<?= $product->thumb_image_url ?>" alt="<?= htmlspecialchars($product->title) ?>">
		    		    </figure>
		    		</div>

		    		<div class="col-xs-12 col-md-5">
		    			<form class="card flat" method="post" action="cart_actions.php?action=add-to-cart">
		    				<input type="hidden" name="product-id" value="<?= $product->id ?>">
		    				<div class="card-section">
		    					<h2><?= $product->title ?></h2>
		    					<h3>$<?= $product->price ?></h3>
		    				</div>
		    				<div class="card-section"><?= $product->collection ?></div>
		    					<div class="grid gap form-control">
		    						<div class="col-xs-4">
		    							<label for="product-amount" class="form-label">Amount</label>
		    							<div class="form-select" >
		    								<select id="product-amount" name="product-amount">
		    									<option>1</option>
		    									<option>2</option>
		    									<option>3</option>
		    									<option>4</option>
		    									<option>5</option>
		    									<option>6</option>
		    									<option>7</option>
		    									<option>8</option>
		    									<option>9</option>
		    									<option>10</option>
		    								</select>
		    							</div>
		    						</div>

		    						<div class="col-xs-8">
		    							<label for="product-size" class="form-label">Size</label>
		    							<div class="form-select">
		    								<select id="product-size" name="product-size">
		    									<option>8 oz</option>
		    									<option>12 oz</option>
		    								</select>
		    							</div>
		    						</div>
		    					</div>

		    					<div class="form-control">
		    						<input type="submit" class="form-button" value="add to cart">
		    					</div>
		    				
		    				<div class="card-section product-description">
		    				    <details class="product-accordion">
		    				        <summary>
		    				            <h3>More than a formula</h3>
		    				            <span class="accordion-icon" aria-hidden="true"></span>
		    				        </summary>

		    				        <p><?= htmlspecialchars($product->description) ?></p>
		    				    </details>
		    				 </div>

		    				    <?php if (!empty($product->instructions)) { ?>

		    				    <div class="card-section product-description">
		    				        <details class="product-accordion">
		    				            <summary>
		    				                <h3>Make it a ritual</h3>
		    				                <span class="accordion-icon" aria-hidden="true"></span>
		    				            </summary>
		    				            <p><?= htmlspecialchars($product->instructions) ?></p>
		    				        </details>

		    				      </div>

		    				    <?php } ?>
		    			</form>
		    		</div>

		    		<div class="col-xs-12 col-md-5"></div>

		    	</div>
		    </div>

		<?php else: ?>
		    <?php include "sections/product-not-found.php"; ?>
		<?php endif; ?>
	</div>

	<?php include "sections/brandvalues.php"; ?>

	<?php if (!empty($product->instructions)): ?>

	    <div class="card medium">
	        <div class="grid gap flex-align-center">

	            <div class="col-xs-12 col-md-6">
	            	<figure class="figure ratio-1-1"><img src="img/unsplash006.jpg" alt="Curl Defining Cream on a stone dish"></figure>
	            </div>
	            <div class="col-xs-12 col-md-6">
	            	<h3>Make it a ritual.</h3>
	            	<p><?= htmlspecialchars($product->instructions) ?></p>
	            </div>
	        </div>
	    </div>

	<?php endif; ?>


	<?php include "sections/footbar.php"; ?>

</body>
</html>
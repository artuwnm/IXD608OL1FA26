<?php

include_once "lib/php/functions.php";

?><!DOCTYPE html>
<html lang="en">
<head>

	<title>Home</title>
	<?php include "sections/meta.php"; ?>

</head>

<body>

	<?php 

	include "sections/navbar.php"; 
	include "lib/php/products.php"; 

	?>


	<div class="hero-window" style="background-image: url('img/hero-banner.png')"></div>

	<div class="container">


		<div class="card">
			<h3>Shop by collection</h3>
			<br>

			<?php include "sections/collection_grid.php"; ?>
		</div>


	</div>

		<div class="container">


		<div class="card">
			<h3>Featured Products</h3>
			<br>
			<?php include "sections/featured_product_list.php"; ?>
		</div>

	</div>

	<?php include "sections/footbar.php"; ?>




</body>
</html>



	
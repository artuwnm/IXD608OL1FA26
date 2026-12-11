<?php

include_once "lib/php/functions.php";
include_once "parts/templates.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>HYGGE</title>
	
	<?php include "parts/meta.php"; ?>
</head>
<body>

	<?php include "parts/navbar.php"; ?>
	
	<div class="container">
		<div class="card hard">
			<h1>Welcome to HYGGE</h1>

			<h2>Modern Furniture</h2>

			<div class="container">
				<h3>Latest Furniture</h3>
				<?php recommendedCategory("furniture"); ?>
				<h3>Latest Kitchen</h3>
				<?php recommendedCategory("kitchen"); ?>
			</div>
			<p><a href="product_list.php">View Collection &rarr;</a></p>
		</div>
	</div>
	
</body>
</html>
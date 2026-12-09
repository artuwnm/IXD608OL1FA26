<?php

	include_once "lib/php/functions.php";
	include_once "sections/templates.php";


?><!DOCTYPE html>
<html lang="en">
<head>
	<title>Product List</title>
	<?php include "sections/meta.php"; ?>

	<script src="lib/js/functions.js"></script>
	<script src="js/templates.js"></script>
	<script src="js/product_list.js"></script>
	<script>

	</script>	
</head>

<body>

	<?php include "sections/navbar.php"; ?>
	<?php include "lib/php/products.php"; ?>

	<div class="container">
		<div class="card">
			<h2>Product List</h2>

			<div class="form-control">
				<form class="hotdog" id="product-search">
					<input type="search" placeholder="Search Products">
				</form>
			</div>


				<div class="form-control">
					<div class="card flat">
						<div class="display-flex">

							<!-- left: buttons, takes all the leftover space -->
							<div class="flex-wrap display-flex flex-gap">
								<div class="flex-none">
									<button data-filter="collection" data-value="" type="button" class="form-button form-button-sort">All</button>
								</div>
								<div class="flex-none">
									<button data-filter="collection" data-value="Cleanse" type="button" class="form-button form-button-sort">Cleanse</button>
								</div>
								<div class="flex-none">
									<button data-filter="collection" data-value="Restore" type="button" class="form-button form-button-sort">Restore</button>
								</div>
								<div class="flex-none">
									<button data-filter="collection" data-value="Shape" type="button" class="form-button form-button-sort">Shape</button>
								</div>
								<div class="flex-none">
									<button data-filter="collection" data-value="Seal" type="button" class="form-button form-button-sort">Seal</button>
								</div>
							</div>

							<div class="flex-stretch"></div>

							<!-- right: select, stays its natural size -->
							<div class="flex-none">
								<div class="form-select">
									<select class="js-sort">
										<option value="1">Newest</option>
										<option value="2">Featured</option>
										<option value="3">Price:Low to High</option>
										<option value="4">Price:High to Low</option>
										<option value="">Name:A to Z</option>
									</select>
								</div>
							</div>

						</div>
					</div>
				</div>



			<div class="product_list grid gap"> </div>


		</div>
	</div>

	<?php include "sections/footbar.php"; ?>

</body>
</html>
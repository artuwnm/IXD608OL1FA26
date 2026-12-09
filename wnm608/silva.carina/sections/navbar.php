<?php

include_once "lib/php/functions.php";

?>

<input type="checkbox" id="menu" class="hidden">
<header class="navbar">
	<div class="container display-flex">
		<div class="flex-none">
			<label for="menu"><h1>Clay & Coil</h1></label>
			
		</div>

		<div class="flex-stretch"></div>

		<div class="flex-none menu-button">
			<label for="menu">&equiv;</label>
		</div>

		<nav class="nav nav-flex flex-none">
			<ul>
				<!-- li*3>a[href=#]>{link $} -->
				<li><a href="index.php">Home</a></li>
				<li><a href="product_list.php">Store</a></li>
				<li><a href="cart.php">
					<span>Cart</span>
					<span class="badge"><?= makeCartBadge(); ?></span>
				
			</a></li>
			</ul>
		</nav>
	</div>
</header>



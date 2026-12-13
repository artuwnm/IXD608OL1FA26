<header class="site-header">
	<div class="container display-flex flex-align-center site-header-inner">
		<a href="index.php" class="logo flex-none <?php echo activeClass(["index.php"]) ?>">FAR<span>&amp;</span>FOUND</a>
		<nav class="main-nav flex-none" aria-label="Main navigation">
			<div class="shop-nav-item">
				<a href="product_list.php" class="nav-link <?php echo activeClass(["product_list.php", "product_item.php"]) ?>">Shop</a>
				<div class="shop-mega-menu">
					<div class="container grid gap md-large">
						<div class="col-xs-4">
							<strong>Discover</strong>
							<a href="product_list.php?sort=newest">New arrivals</a>
							<a href="product_list.php?sort=featured">Featured</a>
							<a href="product_list.php?price=under-50">Under $50</a>
							<a href="product_list.php?availability=in-stock">In stock</a>
						</div>
						<div class="col-xs-4">
							<strong>Categories</strong>
							<?php foreach (array_slice(choicesFrom("category"), 0, 6) as $choice) { ?>
								<a href="product_list.php?category=<?php echo urlencode($choice["value"]) ?>"><?php echo htmlspecialchars($choice["label"]) ?></a>
							<?php } ?>
						</div>
						<div class="col-xs-4">
							<strong>Regions</strong>
							<?php foreach (array_slice(choicesFrom("country"), 0, 6) as $choice) { ?>
								<a href="product_list.php?origin=<?php echo urlencode($choice["value"]) ?>"><?php echo htmlspecialchars($choice["label"]) ?></a>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
			<a href="about.php" class="nav-link <?php echo activeClass(["about.php"]) ?>">About</a>
		</nav>
		<form class="hotdog flex-stretch" action="product_list.php" method="get">
			<img src="img/icons/search.svg" alt="" width="20" height="20">
			<input type="search" name="search" placeholder="Search objects, places, and makers" aria-label="Search objects, places, and makers" autocomplete="off" value="<?php echo htmlspecialchars(cleanParams($_GET)["search"]) ?>">
		</form>
		<a href="product_cart.php" class="header-action flex-none <?php echo activeClass(["product_cart.php", "product_checkout.php", "product_confirmation.php"]) ?>" aria-label="Cart">
			<img src="img/icons/cart.svg" alt="" width="20" height="20"><span class="label">Cart</span><?php if (cartCount() > 0) { ?><span class="badge"><?php echo cartCount() ?></span><?php } ?>
		</a>
		<a href="account.php" class="header-action flex-none <?php echo activeClass(["account.php"]) ?>" aria-label="Me">
			<img src="img/icons/account.svg" alt="" width="20" height="20"><span class="label">Me</span>
		</a>
	</div>
</header>

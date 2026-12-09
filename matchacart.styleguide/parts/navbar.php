<?php include_once "admin/function.php"; ?>

<header class="navbar">
  <div class="container navbar-inner">
    <h2 class="h2-light navbar-logo">matchacart.</h2>

    <input type="checkbox" id="nav-toggle" class="nav-toggle">
    <label for="nav-toggle" class="nav-toggle-label" aria-label="Open menu">☰</label>

    <div class="navbar-menu">
      <form class="navbar-search" action="product_list.php" method="get" role="search">
        <input type="search" id="site-search" name="q" class="hotdog"
               placeholder="Search" aria-label="Search products" autocomplete="off">
      </form>

      <nav class="nav">
        <ul>
          <li><a href="index.php">HOME</a></li>
          <li><a href="product_list.php">SHOP</a></li>
          <li>
            <a href="cart-checkout.php" class="nav-cart">
              CART
              <span class="cart-badge" id="cart-count"><?= makeCartBadge() ?></span>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </div>
</header>
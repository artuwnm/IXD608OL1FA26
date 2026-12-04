
<?php
require_once __DIR__ . '/session.php';

// Calculate total cart quantity
$cartCount = 0;

foreach ($_SESSION['cart'] ?? [] as $item) {

    if (is_array($item)) {
        $cartCount += (int) ($item['quantity'] ?? 0);
    } elseif (is_numeric($item)) {
        $cartCount += (int) $item;
    }

}
?>

<button
    class="mobile-menu-toggle"
    type="button"
    aria-label="Open navigation menu"
    aria-expanded="false"
    aria-controls="main-navigation"
>
    <span></span>
    <span></span>
    <span></span>
</button>

<nav
    class="site-nav"
    id="main-navigation"
    aria-label="Main navigation"
>

    <a href="index.php">Home</a>

    <a href="products.php">Shop</a>

    <a href="index.php#about">About</a>

    <a href="index.php#contact">Contact</a>

    <a class="cart-link" href="cart.php">
        Cart (<?= $cartCount ?>)
    </a>

</nav>

<script>
(function () {

    const toggle = document.querySelector('.mobile-menu-toggle');
    const nav = document.getElementById('main-navigation');

    if (!toggle || !nav) {
        return;
    }

    function setMenu(open) {

        nav.classList.toggle('is-open', open);
        toggle.classList.toggle('is-active', open);

        toggle.setAttribute(
            'aria-expanded',
            String(open)
        );

        toggle.setAttribute(
            'aria-label',
            open ? 'Close navigation menu' : 'Open navigation menu'
        );

    }

    toggle.addEventListener('click', function () {

        setMenu(!nav.classList.contains('is-open'));

    });

    nav.querySelectorAll('a').forEach(function (link) {

        link.addEventListener('click', function () {

            setMenu(false);

        });

    });

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            nav.classList.contains('is-open')
        ) {
            setMenu(false);
            toggle.focus();
        }

    });

})();
</script>

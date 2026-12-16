<?php include __DIR__ . '/parts/header.php'; ?>

<main>

    <!-- Hero Section -->
    <section class="hero">
        <p>MODERN PEARL JEWELRY</p>
        <h2>Made to be worn, not saved.</h2>
        <p>Natural pearls selected for everyday life.</p>
        <a href="shop.php" class="button">Shop Collection</a>
    </section>

    <!-- Featured Products -->
    <section class="products">
        <h2>Featured Pieces</h2>

        <div class="product-grid featured-grid">

            
            <div class="product-card">
                <img src="images/products/nira-pendant.jpg" alt="Nira Pendant">
                <h3>Nira Pendant</h3>
                <p>$325</p>
                <a href="product.php?id=7" class="button">View Details</a>
            </div>

            <div class="product-card">
                <img src="images/products/sabine-earrings.jpg" alt="Sabine Earrings">
                <h3>Sabine Earrings</h3>
                <p>$175</p>
                <a href="product.php?id=4" class="button">View Details</a>
            </div>

            <div class="product-card">
                <img src="images/products/forma-necklace.jpg" alt="Forma Necklace">
                <h3>Forma Necklace</h3>
                <p>$275</p>
                <a href="product.php?id=1" class="button">View Details</a>
            </div>

        </div>
    </section>

    <!-- About Section -->
    <section class="about">
        <h2>Jewelry for everyday moments.</h2>

        <p>
            We choose natural pearls for their individual shape, color,
            and glow, creating simple pieces designed to be worn for years.
        </p>
    </section>

    <!-- Newsletter -->
    <section class="newsletter">
        <h2>Stay in the loop.</h2>
        <p>New pieces, stories, and occasional updates.</p>

        <input type="email" placeholder="Email address">
        <button type="button">Subscribe</button>
    </section>

</main>

<?php include __DIR__ . '/parts/footer.php'; ?>

</body>
</html>
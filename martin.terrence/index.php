<?php
require_once dirname(__DIR__, 3) . '/private_config/database.php';

$sql = "SELECT id, name, price, image, category
        FROM products
        WHERE quantity > 0
        ORDER BY id ASC
        LIMIT 3";

$featured = $conn->query($sql);

include __DIR__ . '/parts/header.php';
?>

<style>
    .home-hero {
        overflow: hidden;
        background: #242424;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 50px;
    }

    .home-hero img {
        display: block;
        width: 100%;
        height: auto;
    }

    .home-hero-content {
        padding: 40px 24px;
        color: #F1ECE4;
    }

    .home-hero-content h2 {
        color: #F1ECE4;
        font-size: clamp(30px, 5vw, 48px);
        margin: 0 0 15px;
    }

    .home-hero-content p {
        max-width: 650px;
        margin: 0 auto 25px;
        line-height: 1.7;
    }

    .gemwhiz-home .home-button {
        display: inline-block;
        background: #85552f;
        color: #ffffff;
        padding: 14px 24px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
    }

    .gemwhiz-home .home-button:hover {
        background: #B98555;
        color: #0B0B0B;
    }

    .home-section-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .home-section-heading h2 {
        font-size: 32px;
        margin-bottom: 12px;
    }

    .home-section-heading p {
        line-height: 1.6;
    }

    .home-featured-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .home-featured-card {
        display: flex;
        flex-direction: column;
        background: #ffffff;
        border: 1px solid #ded5c9;
        border-radius: 8px;
        overflow: hidden;
    }

    .home-featured-card img {
        display: block;
        width: 100%;
        height: 300px;
        object-fit: contain;
        background: #242424;
    }

    .home-featured-info {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 24px;
    }

    .home-featured-info h3 {
        margin: 10px 0;
        font-size: 22px;
    }

    .home-featured-category {
        color: #85552f;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .home-featured-price {
        font-size: 22px;
        font-weight: bold;
        color: #85552f;
    }

    .home-featured-info .home-button {
        margin-top: auto;
        text-align: center;
    }

    .home-shop-all {
        text-align: center;
        margin: 35px 0 50px;
    }

    .home-about {
        background: #242424;
        color: #F1ECE4;
        border-radius: 8px;
        padding: 50px 30px;
        text-align: center;
        margin-bottom: 20px;
    }

    .home-about h2 {
        color: #F1ECE4;
        font-size: 32px;
    }

    .home-about p {
        max-width: 750px;
        margin: 15px auto;
        line-height: 1.8;
    }

    .home-eyebrow {
        color: #B98555;
        text-transform: uppercase;
        letter-spacing: 3px;
        font-size: 12px;
        font-weight: bold;
    }

    @media (max-width: 900px) {
        .home-featured-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .home-featured-grid {
            grid-template-columns: 1fr;
        }

        .home-hero-content {
            padding: 30px 18px;
        }

        .home-featured-card img {
            height: 280px;
        }

        .home-about {
            padding: 30px 20px;
        }
    }
</style>

<div class="gemwhiz-home">

    <section class="home-hero">

        <img
            src="img/Banner.jpg"
            alt="GEMWHIZ handcrafted gemstone jewelry collection"
        >

        <div class="home-hero-content">

            <p class="home-eyebrow">
                Handcrafted Gemstone Jewelry
            </p>

            <h2>Wear Your Magic</h2>

            <p>
                Discover one-of-a-kind gemstone jewelry
                inspired by nature, creativity, and individuality.
                Handcrafted with intention and wrapped in copper.
            </p>

            <a href="products.php" class="home-button">
                Explore the Collection
            </a>

        </div>

    </section>

    <section class="home-featured">

        <div class="home-section-heading">

            <p class="home-eyebrow">
                Discover Your Next Treasure
            </p>

            <h2>Fall Alchemy Collection</h2>

            <p>
                Explore a selection of our handcrafted
                gemstone creations.
            </p>

        </div>

        <div class="home-featured-grid">

            <?php if ($featured && $featured->num_rows > 0): ?>

                <?php while ($product = $featured->fetch_assoc()): ?>

                    <article class="home-featured-card">

                        <?php if (!empty($product['image'])): ?>

                            <a href="product.php?id=<?= (int)$product['id'] ?>">

                                <img
                                    src="img/<?= rawurlencode(basename($product['image'])) ?>"
                                    alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    loading="lazy"
                                >

                            </a>

                        <?php endif; ?>

                        <div class="home-featured-info">

                            <span class="home-featured-category">
                                <?= htmlspecialchars($product['category']) ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($product['name']) ?>
                            </h3>

                            <p class="home-featured-price">
                                $<?= number_format((float)$product['price'], 2) ?>
                            </p>

                            <a
                                href="product.php?id=<?= (int)$product['id'] ?>"
                                class="home-button"
                            >
                                View Product
                            </a>

                        </div>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p>New treasures are coming soon.</p>

            <?php endif; ?>

        </div>

        <div class="home-shop-all">

            <a href="products.php" class="home-button">
                Shop the Entire Collection
            </a>

        </div>

    </section>

    <section class="home-about">

        <p class="home-eyebrow">
            Crafted With Intention
        </p>

        <h2>The Art of GEMWHIZ</h2>

        <p>
            Every piece is created with intention,
            craftsmanship, and an appreciation for
            the natural beauty of gemstones.
        </p>

        <p>
            No two stones are exactly alike.
            Each creation celebrates individuality
            through natural gemstones and handcrafted
            copper wirework.
        </p>

    </section>

</div>

<?php
include __DIR__ . '/parts/footer.php';
$conn->close();
?>
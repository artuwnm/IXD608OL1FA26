<?php
include_once "admin/function.php";
include_once "parts/product_cards.php";

$category = $_GET['category'] ?? '';
$sort     = $_GET['sort'] ?? 'recent';
$q        = $_GET['q'] ?? '';
$result   = getProducts($category, $sort, $q);

$categoryButtons = ['' => 'All', 'featured' => 'Featured', 'baking' => 'Baking', 'gifts' => 'Gifts'];

$sortOptions = [
    'recent'     => 'Most Recent',
    'price_asc'  => 'Price: Lowest to Highest',
    'price_desc' => 'Price: Highest to Lowest',
    'name_asc'   => 'Name: A–Z',
    'name_desc'  => 'Name: Z–A',
];

function filterUrl($current, $changes) {
    $p = array_merge($current, $changes);
    if (($p['sort'] ?? '') === 'recent') unset($p['sort']);
    $p = array_filter($p, fn($v) => $v !== '' && $v !== null);
    return 'product_list.php' . ($p ? '?' . http_build_query($p) : '');
}
$current = ['category' => $category, 'sort' => $sort, 'q' => $q];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Product List</title>
  <?php include "parts/meta.php"; ?>

  <script src="admin/function.js" defer></script>
  <script src="admin/templates.js" defer></script>
</head>

<body>
  <?php include "parts/navbar.php"; ?>

  <div class="container">
    <div class="header-link">
      <a href="index.php">Home</a>
      <a>></a>
      <a href="product_list.php">Collection</a>
    </div>


    <h2>Explore Premium Matcha Selections</h2>

    <p class="paragraph-content">We source directly from Japan's most storied growing regions, preserving the distinct character each terroir imparts, and offer thoughtfully composed gift boxes for those who wish to share this ritual with others. Every product we carry is chosen not for convenience alone, but for the quiet craftsmanship behind it — because matcha, done right, is never rushed.</p>

    <div class="product-controls">
    <nav class="category-filters" aria-label="Filter by category">
      <?php foreach ($categoryButtons as $value => $label): ?>
        <a href="<?= htmlspecialchars(filterUrl($current, ['category' => $value])) ?>"
         class="btn-primary category-btn"
         data-category="<?= $value ?>"
         <?= $category === $value ? 'aria-current="true"' : '' ?>>
        <?= $label ?>
        </a>
      <?php endforeach; ?>
    </nav>

    <form class="option-field sort-form" method="get" action="product_list.php">
      <?php if ($category !== ''): ?><input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>"><?php endif; ?>
      <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= htmlspecialchars($q) ?>"><?php endif; ?>
        <label for="sort-by" class="option-label">Sort by</label>
        <select id="sort-by" name="sort" class="option-select" onchange="this.form.submit()">
          <?php foreach ($sortOptions as $value => $label): ?>
             <option value="<?= $value ?>" <?= $sort === $value ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
    </form>
  </div>

     
    <p id="product-status" class="product-status" aria-live="polite">
      <?= count($result) ? '' : 'No products match your search.' ?>
    </p>

    <div class="product-grid">
      <?php foreach ($result as $product) echo productCard($product); ?>
    </div>
  </div>

  <?php include "parts/footer.php"; ?>
</body>
</html>
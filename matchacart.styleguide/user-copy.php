<?php
require "php/auth.php"; // gives us $pdo
 
// ---------- UPDATE (runs when the edit form is submitted) ----------
if (isset($_GET['id'], $_GET['crud']) && $_GET['crud'] == "update" && $_SERVER['REQUEST_METHOD'] === "POST") {
    $id = (int)$_GET['id'];
 
    // Tidy the images list: "a.webp,  b.webp , " -> "a.webp, b.webp"
    $images = array_filter(array_map('trim', explode(",", $_POST['product-images'] ?? "")));
 
    $sql = "UPDATE products
            SET name = :name,
                price = :price,
                quantity = :quantity,
                category = :category,
                description = :description,
                thumbnail = :thumbnail,
                images = :images,
                date_modify = NOW()
            WHERE id = :id";
 
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":name"        => trim($_POST['product-name']),
        ":price"       => (float)$_POST['product-price'],
        ":quantity"    => max(0, (int)$_POST['product-quantity']),
        ":category"    => $_POST['product-category'],
        ":description" => trim($_POST['product-description']),
        ":thumbnail"   => trim($_POST['product-thumbnail']),
        ":images"      => implode(", ", $images),
        ":id"          => $id,
    ]);
 
    header("Location: user.php?id=$id");
    exit;
}
// ---------- DELETE (runs when the Delete button is clicked) ----------
if (isset($_GET['id'], $_GET['crud']) && $_GET['crud'] == "delete" && $_SERVER['REQUEST_METHOD'] === "POST") {
    $id = (int)$_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
    $stmt->execute([":id" => $id]);

    header("Location: user.php?deleted=1");
    exit;
}

// ---------- READ ONE (edit view) ----------
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$product = null;
 
if ($id !== null) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([":id" => $id]);
    $product = $stmt->fetch(); // false if no match
}
 
// ---------- READ ALL (list view) ----------
if (!$product) {
    // Only what the list needs: id, name and the thumbnail image (no price).
    $products = $pdo->query("SELECT id, name, thumbnail FROM products ORDER BY name")->fetchAll();
}
 
// Options for the category dropdown — these match the categories in your products table.
$categories = ["drinking", "baking", "flavored", "tea-bags", "regional", "gifts"];
 
// Folder where your product images are uploaded (relative to user.php), ending with a slash.
// The thumbnail column only holds the filename, e.g. "baking_matcha.jpg.webp".
$imageFolder = "img/";
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product List</title>
 
    <?php include "parts/meta.php"; ?>

</head>
<body>
 
<header class="navbar">
    <div class="container navbar-inner">
        <h2 class="h2-light navbar-logo">Product Admin</h2>
 
        <div class="navbar-menu">
            <nav class="nav">
                <ul>
                    <li><a href="user.php">Product List</a></li>
                     <li><a href="user.php">Add a Product</a></li>
                </ul>
            </nav>
        </div>
    </div>
</header>
 
<div class="container" id="tableofcontents">
 
<?php if ($product): ?>

    <div class="product-actions">
        <a href="user.php">Back</a>

        <form method="post" action="user.php?id=<?= $product['id'] ?>&crud=delete"
          onsubmit="return confirm('Delete this product? This cannot be undone.');">
            <button type="submit">Delete Product</button>
        </form>
    </div>
 
    <?php
        // Turn the comma-separated images column into a list of filenames.
        $gallery = array_filter(array_map('trim', explode(",", $product['images'] ?? "")));
    ?>
 
    <div class="product-detail-grid">
 
        <!-- ===== LEFT CARD: product information (read-only) ===== -->
        <div class="card soft product-info">
            <h2>Product Info</h2>
 
            <?php if (!empty($product['thumbnail'])): ?>
                <img class="product-info-thumb"
                     src="<?= htmlspecialchars($imageFolder . $product['thumbnail']) ?>"
                     alt="<?= htmlspecialchars($product['name']) ?>">
            <?php else: ?>
                <div class="product-info-thumb product-thumb-empty">No thumbnail</div>
            <?php endif; ?>
 
            <dl class="product-info-list">
                <dt>Name</dt>
                <dd><?= htmlspecialchars($product['name']) ?></dd>
 
                <dt>Price</dt>
                <dd>$<?= number_format((float)$product['price'], 2) ?></dd>
 
                <dt>Quantity</dt>
                <dd><?= (int)($product['quantity'] ?? 0) ?> in stock</dd>
 
                <dt>Category</dt>
                <dd><?= htmlspecialchars(ucfirst($product['category'])) ?></dd>
 
                <dt>Description</dt>
                <dd><?= nl2br(htmlspecialchars($product['description'] ?? "")) ?></dd>
 
                <dt>Thumbnail</dt>
                <dd><?= htmlspecialchars($product['thumbnail'] ?? "—") ?></dd>
 
                <dt>Images</dt>
                <dd>
                    <?php if ($gallery): ?>
                        <div class="product-gallery">
                            <?php foreach ($gallery as $img): ?>
                                <img src="<?= htmlspecialchars($imageFolder . $img) ?>"
                                     alt="<?= htmlspecialchars($product['name']) ?>"
                                     title="<?= htmlspecialchars($img) ?>">
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </dd>
            </dl>
        </div>
 
        <!-- ===== RIGHT CARD: edit form ===== -->
        <div class="card soft">
            <h2>Edit Product</h2>
 
            <form method="post" action="user.php?id=<?= $product['id'] ?>&crud=update">
 
                <div class="form-control">
                    <label for="product-name" class="form-label">Name</label>
                    <input id="product-name" name="product-name" type="text" class="form-input" required
                           value="<?= htmlspecialchars($product['name']) ?>">
                </div>
 
                <div class="form-control">
                    <label for="product-price" class="form-label">Price</label>
                    <input id="product-price" name="product-price" type="number" step="0.01" min="0" class="form-input"
                           value="<?= htmlspecialchars($product['price']) ?>">
                </div>
 
                <div class="form-control">
                    <label for="product-quantity" class="form-label">Quantity</label>
                    <input id="product-quantity" name="product-quantity" type="number" step="1" min="0" class="form-input"
                           value="<?= (int)($product['quantity'] ?? 0) ?>">
                </div>
 
                <div class="form-control">
                    <label for="product-category" class="form-label">Category</label>
                    <select id="product-category" name="product-category" class="form-input">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= $product['category'] == $cat ? "selected" : "" ?>>
                                <?= ucfirst($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
 
                <div class="form-control">
                    <label for="product-description" class="form-label">Description</label>
                    <textarea id="product-description" name="product-description" class="form-input" rows="5"><?= htmlspecialchars($product['description'] ?? "") ?></textarea>
                </div>
 
                <div class="form-control">
                    <label for="product-thumbnail" class="form-label">Thumbnail filename</label>
                    <input id="product-thumbnail" name="product-thumbnail" type="text" class="form-input"
                           value="<?= htmlspecialchars($product['thumbnail'] ?? "") ?>">
                </div>
 
                <div class="form-control">
                    <label for="product-images" class="form-label">Images (filenames, separated by commas)</label>
                    <textarea id="product-images" name="product-images" class="form-input" rows="3"><?= htmlspecialchars($product['images'] ?? "") ?></textarea>
                </div>
 
                <div class="form-control">
                    <input type="submit" class="form-button" value="Save Changes">
                </div>
            </form>
        </div>
 
    </div>
 

 
<?php else: ?>
 
    <h2>Product List</h2>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="product-notice">Product deleted.</p>
    <?php endif; ?>
 
    <div class="card soft">
        <ul class="product-list">
            <?php foreach ($products as $p): ?>
                <li class="product-row">
 
                    <?php if (!empty($p['thumbnail'])): ?>
                        <img class="product-thumb"
                             src="<?= htmlspecialchars($imageFolder . $p['thumbnail']) ?>"
                             alt="<?= htmlspecialchars($p['name']) ?>">
                    <?php else: ?>
                        <div class="product-thumb product-thumb-empty">No image</div>
                    <?php endif; ?>
 
                    <p class="product-title"><?= htmlspecialchars($p['name']) ?></p>
 
                    <a class="product-edit" href="user.php?id=<?= $p['id'] ?>">Edit</a>
 
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
 
<?php endif; ?>
 
</div>
</body>
</html>
<?php
require "php/auth.php"; 

$categories = ["drinking", "baking", "flavored", "tea-bags", "regional", "gifts"];

$imageFolder = "img/";

function clean_image_list($text) {
    $list = array_filter(array_map('trim', explode(",", $text ?? "")));
    return implode(", ", $list);
}

$crud = $_GET['crud'] ?? "";
$isPost = $_SERVER['REQUEST_METHOD'] === "POST";

// CREATE (Add Product Form) 
if ($crud == "create" && $isPost) {
    $category = in_array($_POST['product-category'] ?? "", $categories) ? $_POST['product-category'] : $categories[0];

    $sql = "INSERT INTO products
                (name, price, quantity, category, description, thumbnail, images,
                 packaging, featured, date_create, date_modify)
            VALUES
                (:name, :price, :quantity, :category, :description, :thumbnail, :images,
                 '', 0, NOW(), NOW())";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":name"        => trim($_POST['product-name']),
        ":price"       => (float)$_POST['product-price'],
        ":quantity"    => max(0, (int)$_POST['product-quantity']),
        ":category"    => $category,
        ":description" => trim($_POST['product-description']),
        ":thumbnail"   => trim($_POST['product-thumbnail']),
        ":images"      => clean_image_list($_POST['product-images'] ?? ""),
    ]);

    $newId = $pdo->lastInsertId();
    header("Location: user.php?id=$newId&added=1");
    exit;
}

// UPDATE (Edit Product form) 
if (isset($_GET['id']) && $crud == "update" && $isPost) {
    $id = (int)$_GET['id'];
    $category = in_array($_POST['product-category'] ?? "", $categories) ? $_POST['product-category'] : $categories[0];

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
        ":category"    => $category,
        ":description" => trim($_POST['product-description']),
        ":thumbnail"   => trim($_POST['product-thumbnail']),
        ":images"      => clean_image_list($_POST['product-images'] ?? ""),
        ":id"          => $id,
    ]);

    header("Location: user.php?id=$id&saved=1");
    exit;
}

// DELETE FUNCTION
if (isset($_GET['id']) && $crud == "delete" && $isPost) {
    $id = (int)$_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
    $stmt->execute([":id" => $id]);

    header("Location: user.php?deleted=1");
    exit;
}

$isAdd = ($crud == "add");

// READ EDIT PAGE 
$product = null;
if (!$isAdd && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([":id" => (int)$_GET['id']]);
    $product = $stmt->fetch(); // false if no match
}

// READ LIST PAGE 
if (!$isAdd && !$product) {
    $products = $pdo->query("SELECT id, name, thumbnail FROM products ORDER BY name")->fetchAll();
}

// EMPTY FOR ADD PAGE
if ($isAdd) {
    $form = ["name" => "", "price" => "", "quantity" => 0, "category" => $categories[0],
             "description" => "", "thumbnail" => "", "images" => ""];
} else {
    $form = $product;
}

// DISPLAY IMAGE
function product_img($folder, $filename, $alt, $class) {
    return '<img class="' . $class . '"'
         . ' src="' . htmlspecialchars($folder . $filename) . '"'
         . ' alt="' . htmlspecialchars($alt) . '"'
         . ' title="' . htmlspecialchars($filename) . '"'
         . ' onerror="imgMissing(this)">';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $isAdd ? "Add a Product" : ($product ? "Edit Product" : "Product List") ?></title>

    <?php include "parts/meta.php"; ?>

    <link rel="stylesheet" href="lib/styleguide.css">

    <script>
        // MISSING IMAGE NOTICE
        function imgMissing(img) {
            var box = document.createElement("div");
            box.className = img.className + " img-missing";
            box.title = img.title;
            box.appendChild(document.createTextNode("Not found:"));
            box.appendChild(document.createElement("br"));
            box.appendChild(document.createTextNode(img.title));
            img.replaceWith(box);
        }
    </script>



</head>
<body>

<header class="navbar">
    <div class="container navbar-inner">
        <h2 class="h2-light navbar-logo">Product Admin</h2>

        <div class="navbar-menu">
            <nav class="nav">
                <ul>
                    <li><a href="user.php">Product List</a></li>
                    <li><a href="user.php?crud=add">Add a Product</a></li>
                </ul>
            </nav>
        </div>
    </div>
</header>

<div class="container" id="tableofcontents">

<?php if ($isAdd || $product): ?>

    <div class="product-actions">
        <a href="user.php" class="action-link">Back</a>

        <?php if ($product): ?>
            <form method="post" action="user.php?id=<?= $product['id'] ?>&crud=delete"
                  onsubmit="return confirm('Delete this product? This cannot be undone.');">
                <button type="submit" class="action-link">Delete Product</button>
            </form>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['added'])): ?>
        <p class="product-notice">Product added.</p>
    <?php elseif (isset($_GET['saved'])): ?>
        <p class="product-notice">Changes saved.</p>
    <?php endif; ?>

    <?php $gallery = array_filter(array_map('trim', explode(",", $form['images'] ?? ""))); ?>

    <div class="product-detail-grid">

        <div class="card soft product-info">
            <h2><?= $isAdd ? "Preview" : "Product Info" ?></h2>

            <div id="preview-thumb">
                <?php if (!empty($form['thumbnail'])): ?>
                    <?= product_img($imageFolder, $form['thumbnail'], $form['name'], "product-info-thumb") ?>
                <?php else: ?>
                    <div class="product-info-thumb product-thumb-empty">No thumbnail</div>
                <?php endif; ?>
            </div>

            <dl class="product-info-list">
                <dt>Name</dt>
                <dd id="preview-name"><?= $form['name'] !== "" ? htmlspecialchars($form['name']) : "—" ?></dd>

                <dt>Price</dt>
                <dd id="preview-price"><?= $form['price'] !== "" ? "$" . number_format((float)$form['price'], 2) : "—" ?></dd>

                <dt>Quantity</dt>
                <dd id="preview-quantity"><?= (int)($form['quantity'] ?? 0) ?> in stock</dd>

                <dt>Category</dt>
                <dd id="preview-category"><?= htmlspecialchars(ucfirst($form['category'])) ?></dd>

                <dt>Description</dt>
                <dd id="preview-description"><?= $form['description'] !== "" ? nl2br(htmlspecialchars($form['description'])) : "—" ?></dd>

                <dt>Thumbnail</dt>
                <dd id="preview-thumbnail-name"><?= $form['thumbnail'] !== "" ? htmlspecialchars($form['thumbnail']) : "—" ?></dd>

                <dt>Images</dt>
                <dd>
                    <div class="product-gallery" id="preview-gallery">
                        <?php foreach ($gallery as $img): ?>
                            <?= product_img($imageFolder, $img, $form['name'], "gallery-img") ?>
                        <?php endforeach; ?>
                    </div>
                    <?php if (!$gallery): ?><span id="preview-gallery-empty">—</span><?php endif; ?>
                </dd>
            </dl>
        </div>

        <div class="card soft">
            <h2><?= $isAdd ? "Add a Product" : "Edit Product" ?></h2>

            <form method="post"
                  action="<?= $isAdd ? "user.php?crud=create" : "user.php?id=" . $product['id'] . "&crud=update" ?>">

                <div class="form-control">
                    <label for="product-name" class="form-label">Name</label>
                    <input id="product-name" name="product-name" type="text" class="form-input" required
                           value="<?= htmlspecialchars($form['name']) ?>">
                </div>

                <div class="form-control">
                    <label for="product-price" class="form-label">Price</label>
                    <input id="product-price" name="product-price" type="number" step="0.01" min="0" class="form-input" required
                           value="<?= htmlspecialchars($form['price']) ?>">
                </div>

                <div class="form-control">
                    <label for="product-quantity" class="form-label">Quantity</label>
                    <input id="product-quantity" name="product-quantity" type="number" step="1" min="0" class="form-input"
                           value="<?= (int)($form['quantity'] ?? 0) ?>">
                </div>

                <div class="form-control">
                    <label for="product-category" class="form-label">Category</label>
                    <select id="product-category" name="product-category" class="form-input">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= $form['category'] == $cat ? "selected" : "" ?>>
                                <?= ucfirst($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-control">
                    <label for="product-description" class="form-label">Description</label>
                    <textarea id="product-description" name="product-description" class="form-input" rows="5"><?= htmlspecialchars($form['description'] ?? "") ?></textarea>
                </div>

                <div class="form-control">
                    <label for="product-thumbnail" class="form-label">Thumbnail</label>
                    <input id="product-thumbnail" name="product-thumbnail" type="text" class="form-input"
                           placeholder="e.g. baking_matcha.webp"
                           value="<?= htmlspecialchars($form['thumbnail'] ?? "") ?>">
                </div>

                <div class="form-control">
                    <label for="product-images" class="form-label">Images</label>
                    <textarea id="product-images" name="product-images" class="form-input" rows="3"
                              placeholder="e.g. baking_matcha.webp, baking_matcha_2.webp"><?= htmlspecialchars($form['images'] ?? "") ?></textarea>
                </div>

                <div class="form-control">
                    <input type="submit" class="form-button" value="<?= $isAdd ? "Add Product" : "Save Changes" ?>">
                </div>
            </form>
        </div>

    </div>

    <?php if ($isAdd): ?>
    <script>
        // LIVE UPDATE, MATCH TO ADD CARD
        (function () {
            var folder = <?= json_encode($imageFolder) ?>;
            function $(id) { return document.getElementById(id); }
            function text(id, value) { $(id).textContent = value === "" ? "—" : value; }

            function imgTag(file, cls) {
                var img = document.createElement("img");
                img.className = cls;
                img.src = folder + file;
                img.title = file;
                img.onerror = function () { imgMissing(img); };
                return img;
            }

            function update() {
                var name = $("product-name").value.trim();
                var price = $("product-price").value;
                var cat = $("product-category").value;
                var thumb = $("product-thumbnail").value.trim();
                var images = $("product-images").value.split(",").map(function (s) { return s.trim(); }).filter(Boolean);

                text("preview-name", name);
                text("preview-price", price === "" ? "" : "$" + Number(price).toFixed(2));
                $("preview-quantity").textContent = ($("product-quantity").value || 0) + " in stock";
                text("preview-category", cat.charAt(0).toUpperCase() + cat.slice(1));
                text("preview-description", $("product-description").value.trim());
                text("preview-thumbnail-name", thumb);

                var t = $("preview-thumb");
                t.innerHTML = "";
                if (thumb) {
                    t.appendChild(imgTag(thumb, "product-info-thumb"));
                } else {
                    var empty = document.createElement("div");
                    empty.className = "product-info-thumb product-thumb-empty";
                    empty.textContent = "No thumbnail";
                    t.appendChild(empty);
                }

                var g = $("preview-gallery");
                g.innerHTML = "";
                images.forEach(function (f) { g.appendChild(imgTag(f, "gallery-img")); });
                var dash = $("preview-gallery-empty");
                if (dash) dash.style.display = images.length ? "none" : "";
            }

            document.querySelectorAll(".product-detail-grid .form-input").forEach(function (el) {
                el.addEventListener("input", update);
                el.addEventListener("change", update);
            });
        })();
    </script>
    <?php endif; ?>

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
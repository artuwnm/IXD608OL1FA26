<?php

require_once __DIR__ . '/../../php/auth.php';
require_once __DIR__ . '/../../php/functions.php';

function escape($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$conn = makeConn();

$error = "";
$products = [];

$product = [
    "id" => "",
    "name" => "",
    "description" => "",
    "price" => "",
    "category" => "",
    "scent" => "",
    "size" => "",
    "image" => ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? null;

    if (!sopheaVerifyCsrf($token)) {
        http_response_code(403);
        exit("Invalid request. Please refresh the page and try again.");
    }

    $action = $_POST["action"] ?? "";

    if ($action === "create" || $action === "update") {

        $id = filter_var(
            $_POST["id"] ?? null,
            FILTER_VALIDATE_INT
        );

        $name = trim($_POST["name"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $price = trim($_POST["price"] ?? "");
        $category = trim($_POST["category"] ?? "");
        $scent = trim($_POST["scent"] ?? "");
        $size = trim($_POST["size"] ?? "");
        $image = trim($_POST["image"] ?? "");

        $product = [
            "id" => $id ?: "",
            "name" => $name,
            "description" => $description,
            "price" => $price,
            "category" => $category,
            "scent" => $scent,
            "size" => $size,
            "image" => $image
        ];

        if (
            $name === "" ||
            $description === "" ||
            $category === "" ||
            !is_numeric($price) ||
            (float) $price < 0 ||
            strlen($name) > 128 ||
            strlen($category) > 64 ||
            strlen($scent) > 128 ||
            strlen($size) > 32 ||
            strlen($image) > 256
        ) {

            $error = "Please enter valid product information.";

        } elseif ($action === "update" && (!$id || $id < 1)) {

            $error = "Invalid product ID.";

        } else {

            $price = (float) $price;

            if ($action === "create") {

                $query = "
                    INSERT INTO products
                    (
                        name,
                        description,
                        price,
                        category,
                        scent,
                        size,
                        image
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ";

                $stmt = $conn->prepare($query);

                $stmt->bind_param(
                    "ssdssss",
                    $name,
                    $description,
                    $price,
                    $category,
                    $scent,
                    $size,
                    $image
                );

                $stmt->execute();
                $stmt->close();

                header("Location: products.php", true, 303);
                exit;
            }

            if ($action === "update") {

                $query = "
                    UPDATE products
                    SET
                        name = ?,
                        description = ?,
                        price = ?,
                        category = ?,
                        scent = ?,
                        size = ?,
                        image = ?
                    WHERE id = ?
                ";

                $stmt = $conn->prepare($query);

                $stmt->bind_param(
                    "ssdssssi",
                    $name,
                    $description,
                    $price,
                    $category,
                    $scent,
                    $size,
                    $image,
                    $id
                );

                $stmt->execute();
                $stmt->close();

                header(
                    "Location: products.php?id=" . $id,
                    true,
                    303
                );

                exit;
            }
        }
    }

    if ($action === "delete") {

        $id = filter_var(
            $_POST["id"] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id && $id > 0) {

            $stmt = $conn->prepare(
                "DELETE FROM products WHERE id = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            header("Location: products.php", true, 303);
            exit;

        } else {

            $error = "Invalid product ID.";

        }
    }
}

$id = filter_input(
    INPUT_GET,
    "id",
    FILTER_VALIDATE_INT
);

if (
    $id &&
    $_SERVER["REQUEST_METHOD"] !== "POST"
) {

    $stmt = $conn->prepare(
        "SELECT * FROM products WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
    }

    $stmt->close();
}

$result = makeQuery(
    $conn,
    "SELECT * FROM products ORDER BY id ASC"
);

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

$result->free();
$conn->close();

$isEditing = !empty($product["id"]);

$csrfToken = sopheaCsrfToken();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="robots" content="noindex, nofollow">

    <title>SOPHEA | Product Admin</title>

    <link rel="stylesheet"
          href="/IXD608OL1FA26/amaya.jonathan/css/admin.css?v=5">

</head>

<body class="sophea-products-page">

    <?php include __DIR__ . '/../../parts/admin-header.php'; ?>

    <main class="container">

        <h1 class="page-title">
            Product Administration
        </h1>

        <p class="page-description">
            Manage the SOPHEA product collection.
        </p>

        <?php if ($error !== ""): ?>

            <div class="error">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>

        <div class="admin-grid">

            <section class="card">

                <h2>Product List</h2>

                <ul class="product-list">

                    <?php foreach ($products as $item): ?>

                        <li>

                            <a href="products.php?id=<?= (int) $item["id"] ?>#product-form">

                                <span class="product-name">
                                    <?= escape($item["name"]) ?>
                                </span>

                                <span class="product-price">
                                    $<?= number_format(
                                        (float) $item["price"],
                                        2
                                    ) ?>
                                </span>

                            </a>

                        </li>

                    <?php endforeach; ?>

                </ul>

                <?php if (count($products) === 0): ?>

                    <p>No products found.</p>

                <?php endif; ?>

            </section>

            <section class="card" id="product-form">

                <h2>
                    <?= $isEditing ? "Edit Product" : "Add New Product" ?>
                </h2>

                <form method="POST"
                      action="products.php<?= $isEditing ? '?id=' . (int) $product['id'] : '' ?>">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= escape($csrfToken) ?>">

                    <input type="hidden"
                           name="action"
                           value="<?= $isEditing ? 'update' : 'create' ?>">

                    <input type="hidden"
                           name="id"
                           value="<?= escape($product["id"]) ?>">

                    <div class="form-control">

                        <label for="name">
                            Product Name
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               maxlength="128"
                               value="<?= escape($product["name"]) ?>"
                               required>

                    </div>

                    <div class="form-control">

                        <label for="description">
                            Description
                        </label>

                        <textarea id="description"
                                  name="description"
                                  required><?= escape($product["description"]) ?></textarea>

                    </div>

                    <div class="form-control">

                        <label for="price">
                            Price
                        </label>

                        <input type="number"
                               id="price"
                               name="price"
                               step="0.01"
                               min="0"
                               value="<?= escape($product["price"]) ?>"
                               required>

                    </div>

                    <div class="form-control">

                        <label for="category">
                            Category
                        </label>

                        <input type="text"
                               id="category"
                               name="category"
                               maxlength="64"
                               value="<?= escape($product["category"]) ?>"
                               required>

                    </div>

                    <div class="form-control">

                        <label for="scent">
                            Scent
                        </label>

                        <input type="text"
                               id="scent"
                               name="scent"
                               maxlength="128"
                               value="<?= escape($product["scent"]) ?>"
                               required>

                    </div>

                    <div class="form-control">

                        <label for="size">
                            Size
                        </label>

                        <input type="text"
                               id="size"
                               name="size"
                               maxlength="32"
                               value="<?= escape($product["size"]) ?>"
                               required>

                    </div>

                    <div class="form-control">

                        <label for="image">
                            Image Path
                        </label>

                        <input type="text"
                               id="image"
                               name="image"
                               maxlength="256"
                               value="<?= escape($product["image"]) ?>"
                               placeholder="img/store/sophea-obsidian.png">

                    </div>

                    <div class="form-actions">

                        <button type="submit"
                                class="button">

                            <?= $isEditing ? "Save Changes" : "Add Product" ?>

                        </button>

                        <?php if ($isEditing): ?>

                            <a href="products.php#product-form"
                               class="button button-secondary">
                                Cancel
                            </a>

                        <?php endif; ?>

                    </div>

                </form>

                <?php if ($isEditing): ?>

                    <form method="POST"
                          action="products.php"
                          onsubmit="return confirm('Delete this product?');">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= escape($csrfToken) ?>">

                        <input type="hidden"
                               name="action"
                               value="delete">

                        <input type="hidden"
                               name="id"
                               value="<?= (int) $product["id"] ?>">

                        <div class="form-actions">

                            <button type="submit"
                                    class="button button-delete">
                                Delete Product
                            </button>

                        </div>

                    </form>

                <?php endif; ?>

            </section>

        </div>

    </main>

    <?php include __DIR__ . '/../../parts/admin-footer.php'; ?>

</body>
</html>
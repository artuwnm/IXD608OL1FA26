
<?php
require_once __DIR__ . '/../parts/db-pdo.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY id ASC");
$products = $stmt->fetchAll();

function escape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Product Admin | Morning Brew Coffee</title>

    <link rel="stylesheet" href="../css/storetheme.css">

    <style>
        .admin-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin: 24px 0;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        .admin-table th,
        .admin-table td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .admin-table th {
            background: #4b3024;
            color: #fff;
        }

        .admin-table tr:hover {
            background: #f8f5f1;
        }

        .admin-actions {
            display: flex;
            gap: 8px;
        }

        .admin-button {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .admin-add {
            background: #4b3024;
            color: #fff;
        }

        .admin-edit {
            background: #e8eef5;
            color: #24568a;
        }

        .admin-delete {
            background: #fbe8e8;
            color: #b42318;
        }

        .admin-button:hover {
            opacity: 0.8;
        }
    </style>

</head>

<body>

<main>
    <section class="section">
        <div class="container">

            <div class="section-heading">
                <p class="eyebrow">Morning Brew Coffee</p>
                <h1>Product Administration</h1>
                <p>Manage your store products and inventory.</p>
            </div>

            <div class="admin-toolbar">

                <div>
                    <h2>Product List</h2>
                    <p>Total Products: <?= count($products) ?></p>
                </div>

                <a href="add.php"
                   class="admin-button admin-add">
                    + Add Product
                </a>

            </div>

            <div style="overflow-x: auto;">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($products as $product): ?>

                            <tr>

                                <td><?= (int) $product['id'] ?></td>

                                <td>
                                    <img
                                        src="../images/products/<?= escape(basename($product['image'])) ?>"
                                        alt="<?= escape($product['name']) ?>"
                                        style="width: 70px; height: 70px; object-fit: contain;"
                                    >
                                </td>

                                <td><?= escape($product['name']) ?></td>

                                <td><?= escape($product['category']) ?></td>

                                <td>
                                    $<?= number_format($product['price'], 2) ?>
                                </td>

                                <td><?= (int) $product['stock'] ?></td>

                                <td>

                                    <div class="admin-actions">

                                        <a href="edit.php?id=<?= (int) $product['id'] ?>"
                                           class="admin-button admin-edit">
                                            Edit
                                        </a>

                                        <a href="delete.php?id=<?= (int) $product['id'] ?>"
                                           class="admin-button admin-delete">
                                            Delete
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <p style="margin-top: 24px;">
                <a href="../index.php" class="text-link">
                    Back to Store
                </a>
            </p>

        </div>
    </section>
</main>

</body>
</html>

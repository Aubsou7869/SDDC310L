

<?php
// SDC310L Week 4 - Product Management View
require_once __DIR__ . "/controller.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Gundam Tech Corner - Manage Products</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="site-header">
    <div class="wrap header-row">
        <div>
            <span class="eyebrow">SDC310L - WEEK 4 MVC</span>
            <h1>Product Management</h1>
            <p>Create, Read, Update, Delete</p>
        </div>

        <a class="nav-link" href="catalog.php">
            Back to Catalog
        </a>
    </div>
</header>

<main class="wrap">

    <h2>Manage Products</h2>

    <?php if (isset($_GET["saved"])): ?>
        <p class="success-message">
            Product changes saved successfully!
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error-message"><?= e($error) ?></p>
    <?php endif; ?>

    <section class="admin-panel">
        <h3>Add New Product</h3>

        <form method="POST" class="admin-form">

            <input type="hidden" name="csrf"
                   value="<?= e($_SESSION["csrf"]) ?>">

            <label>Product Name</label>
            <input type="text" name="product_name"
                   maxlength="100" required>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <label>Price</label>
            <input type="number" name="price"
                   min="0" max="99999999.99"
                   step="0.01" required>

            <button name="action" value="create">
                Add Product
            </button>
        </form>
    </section>

    <h3>Existing Products</h3>

    <?php foreach ($products as $product): ?>

        <section class="admin-panel">

            <h3>
                Product #<?= (int)$product["product_id"] ?>
            </h3>

            <form method="POST" class="admin-form">

                <input type="hidden" name="csrf"
                       value="<?= e($_SESSION["csrf"]) ?>">

                <input type="hidden" name="product_id"
                       value="<?= (int)$product["product_id"] ?>">

                <label>Product Name</label>
                <input type="text" name="product_name"
                       maxlength="100"
                       value="<?= e($product["product_name"]) ?>"
                       required>

                <label>Description</label>
                <textarea name="description" required><?= e($product["description"]) ?></textarea>

                <label>Price</label>
                <input type="number" name="price"
                       min="0" max="99999999.99"
                       step="0.01"
                       value="<?= e($product["price"]) ?>"
                       required>

                <button name="action" value="update">
                    Save Changes
                </button>
            </form>

            <form method="POST"
                  onsubmit="return confirm('Delete this product?');">

                <input type="hidden" name="csrf"
                       value="<?= e($_SESSION["csrf"]) ?>">

                <input type="hidden" name="product_id"
                       value="<?= (int)$product["product_id"] ?>">

                <button type="submit"
                        name="action"
                        value="delete"
                        class="delete-button">
                    Delete Product
                </button>
            </form>

        </section>

    <?php endforeach; ?>

</main>

<footer class="wrap">
    SDC310L Course Project - Week 4 MVC
</footer>

</body>
</html>

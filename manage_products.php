<?php
// SDC310L Week 3 - Product CRUD Management
session_start();
require_once __DIR__ . "/products.php";

if (!isset($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        http_response_code(403);
        exit("Invalid form submission.");
    }

    $action = $_POST["action"] ?? "";
    $id = filter_var(
        $_POST["product_id"] ?? null,
        FILTER_VALIDATE_INT
    );

    $name = trim($_POST["product_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $priceInput = trim((string)($_POST["price"] ?? ""));

    try {
        if ($action === "delete") {
            if (!$id || $id < 1) {
                throw new Exception("Invalid product ID.");
            }

            deleteProduct($pdo, $id);
            $message = "Product deleted successfully.";

        } elseif ($action === "add" || $action === "update") {

            if ($name === "" || $description === "") {
                throw new Exception("All fields are required.");
            }

            if (strlen($name) > 100) {
                throw new Exception("Product name is too long.");
            }

            if (!is_numeric($priceInput) ||
                (float)$priceInput < 0) {
                throw new Exception("Enter a valid nonnegative price.");
            }

            $price = round((float)$priceInput, 2);

            if ($price > 99999999.99) {
                throw new Exception("Price is too large.");
            }

            if ($action === "add") {
                addProduct($pdo, $name, $description, $price);
                $message = "Product added successfully.";
            } else {
                if (!$id || $id < 1) {
                    throw new Exception("Invalid product ID.");
                }

                updateProduct(
                    $pdo, $id, $name, $description, $price
                );
                $message = "Product updated successfully.";
            }
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

$products = getProducts($pdo);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Manage Products</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="site-header">
    <div class="wrap header-row">
        <div>
            <span class="eyebrow">SDC310L - WEEK 3</span>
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

    <?php if ($message): ?>
        <p class="success-message"><?= e($message) ?></p>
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

            <button type="submit" name="action" value="add">
                Add Product
            </button>
        </form>
    </section>

    <h3>Existing Products</h3>

    <?php foreach ($products as $product): ?>

        <section class="admin-panel">
            <form method="POST" class="admin-form">

                <input type="hidden" name="csrf"
                       value="<?= e($_SESSION["csrf"]) ?>">

                <input type="hidden" name="product_id"
                       value="<?= (int)$product["product_id"] ?>">

                <h3>Product #<?= (int)$product["product_id"] ?></h3>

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

                <div class="admin-buttons">
                    <button type="submit"
                            name="action" value="update">
                        Save Changes
                    </button>

                    <button type="submit"
                            name="action" value="delete"
                            formnovalidate
                            onclick="return confirm('Delete this product?');">
                        Delete Product
                    </button>
                </div>

            </form>
        </section>

    <?php endforeach; ?>

</main>

</body>
</html>

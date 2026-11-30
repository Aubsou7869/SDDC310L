<?php
// SDC310L Week 3 - Product Catalog
session_start();
require_once __DIR__ . "/products.php";

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

if (!isset($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

// Handle cart actions
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        http_response_code(403);
        exit("Invalid form submission.");
    }

    $id = filter_var(
        $_POST["product_id"] ?? null,
        FILTER_VALIDATE_INT
    );

    $action = $_POST["action"] ?? "";

    if ($id && $id > 0 && getProduct($pdo, $id)) {
        $current = $_SESSION["cart"][$id] ?? 0;

        if ($action === "add" || $action === "increase") {
            $_SESSION["cart"][$id] = $current + 1;
        } elseif ($action === "decrease") {
            if ($current <= 1) {
                unset($_SESSION["cart"][$id]);
            } else {
                $_SESSION["cart"][$id] = $current - 1;
            }
        } elseif ($action === "remove") {
            unset($_SESSION["cart"][$id]);
        }
    }

    header("Location: catalog.php");
    exit;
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
    <title>Gundam Tech Corner - Catalog</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="site-header">
    <div class="wrap header-row">
        <div>
            <span class="eyebrow">SDC310L - WEEK 3</span>
            <h1>Gundam Tech Corner</h1>
            <p>Online Shopping Catalog</p>
        </div>

        <nav>
            <a class="nav-link" href="cart.php">
                View Cart
            </a>
            <a class="nav-link" href="manage_products.php">
                Manage Products
            </a>
        </nav>
    </div>
</header>

<main class="wrap">

    <div class="page-heading">
        <div>
            <h2>Product Catalog</h2>
            <p>Select products to add to your cart.</p>
        </div>
        <span class="count">
            <?= count($products) ?> Products
        </span>
    </div>

    <div class="product-grid">

        <?php foreach ($products as $product): ?>
            <?php
                $id = (int)$product["product_id"];
                $quantity = $_SESSION["cart"][$id] ?? 0;
            ?>

            <article class="product">

                <span class="product-id">
                    PRODUCT #<?= $id ?>
                </span>

                <h3>
                    <?= e($product["product_name"]) ?>
                </h3>

                <p class="description">
                    <?= e($product["description"]) ?>
                </p>

                <p class="price">
                    $<?= number_format($product["price"], 2) ?>
                </p>

                <p class="quantity">
                    Quantity in Cart:
                    <strong><?= $quantity ?></strong>
                </p>

                <form method="POST" class="cart-controls">
                    <input type="hidden" name="csrf"
                           value="<?= e($_SESSION["csrf"]) ?>">
                    <input type="hidden" name="product_id"
                           value="<?= $id ?>">

                    <button name="action" value="add">
                        Add to Cart
                    </button>

                    <button name="action" value="decrease"
                            <?= $quantity === 0 ? "disabled" : "" ?>>
                        -
                    </button>

                    <button name="action" value="increase">
                        +
                    </button>

                    <button name="action" value="remove"
                            <?= $quantity === 0 ? "disabled" : "" ?>>
                        Remove
                    </button>
                </form>

            </article>

        <?php endforeach; ?>

    </div>

</main>

<footer class="wrap">
    SDC310L Course Project - Week 3
</footer>

</body>
</html>


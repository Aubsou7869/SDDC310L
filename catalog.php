
<?php
// SDC310L Week 4 - Catalog View
require_once __DIR__ . "/controller.php";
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
            <span class="eyebrow">SDC310L - WEEK 4 MVC</span>
            <h1>Gundam Tech Corner</h1>
            <p>Online Shopping Catalog</p>
        </div>

        <nav>
            <a class="nav-link" href="cart.php">
                View Cart (<?= $cartSummary["count"] ?>)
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

                <h3><?= e($product["product_name"]) ?></h3>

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

                <form method="POST"
                      action="cart_action.php"
                      class="cart-controls">

                    <input type="hidden"
                           name="csrf"
                           value="<?= e($_SESSION["csrf"]) ?>">

                    <input type="hidden"
                           name="product_id"
                           value="<?= $id ?>">

                    <button name="action" value="add">
                        Add to Cart
                    </button>

                    <button name="action" value="decrease"
                        <?= $quantity == 0 ? "disabled" : "" ?>>
                        -
                    </button>

                    <button name="action" value="increase">
                        +
                    </button>

                    <button name="action" value="remove"
                        <?= $quantity == 0 ? "disabled" : "" ?>>
                        Remove
                    </button>
                </form>
            </article>

        <?php endforeach; ?>

    </div>
</main>

<footer class="wrap">
    SDC310L Course Project - Week 4 MVC
</footer>

</body>
</html>


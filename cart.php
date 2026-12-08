

<?php
// SDC310L Week 4 - Cart View
require_once __DIR__ . "/controller.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Gundam Tech Corner - Cart</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="site-header">
    <div class="wrap header-row">
        <div>
            <span class="eyebrow">SDC310L - WEEK 4 MVC</span>
            <h1>Gundam Tech Corner</h1>
            <p>Your Shopping Cart</p>
        </div>

        <a class="nav-link" href="catalog.php">
            Continue Shopping
        </a>
    </div>
</header>

<main class="wrap">

    <div class="page-heading">
        <h2>Your Shopping Cart</h2>
    </div>

    <?php if (empty($cartSummary["items"])): ?>

        <section class="empty-cart">
            <h3>Your Cart is Empty</h3>
            <p>Add products from the catalog.</p>

            <a class="primary-link" href="catalog.php">
                Browse Products
            </a>
        </section>

    <?php else: ?>

        <div class="cart-table-wrap">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Product Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($cartSummary["items"] as $item): ?>

                    <tr>
                        <td><?= (int)$item["product_id"] ?></td>

                        <td><?= e($item["product_name"]) ?></td>

                        <td>
                            $<?= number_format($item["price"], 2) ?>
                        </td>

                        <td><?= $item["quantity"] ?></td>

                        <td>
                            $<?= number_format($item["line_total"], 2) ?>
                        </td>

                        <td>
                            <form method="POST"
                                  action="cart_action.php"
                                  class="cart-actions">

                                <input type="hidden"
                                       name="csrf"
                                       value="<?= e($_SESSION["csrf"]) ?>">

                                <input type="hidden"
                                       name="product_id"
                                       value="<?= (int)$item["product_id"] ?>">

                                <input type="hidden"
                                       name="return_to"
                                       value="cart">

                                <button name="action"
                                        value="decrease">-</button>

                                <button name="action"
                                        value="increase">+</button>

                                <button name="action"
                                        value="remove">Remove</button>
                            </form>
                        </td>
                    </tr>

                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <section class="order-summary">
            <h3>Order Summary</h3>

            <p>Total Items:
                <strong><?= $cartSummary["count"] ?></strong>
            </p>

            <p>Subtotal:
                <strong>
                    $<?= number_format($cartSummary["subtotal"], 2) ?>
                </strong>
            </p>

            <p>Tax (5%):
                <strong>
                    $<?= number_format($cartSummary["tax"], 2) ?>
                </strong>
            </p>

            <p>Shipping (10%):
                <strong>
                    $<?= number_format($cartSummary["shipping"], 2) ?>
                </strong>
            </p>

            <h3>
                Order Total:
                $<?= number_format($cartSummary["total"], 2) ?>
            </h3>

            <a class="primary-link" href="catalog.php">
                Continue Shopping
            </a>

            <p>Checkout will be completed in Week 5.</p>
        </section>

    <?php endif; ?>

</main>

<footer class="wrap">
    SDC310L Course Project - Week 4 MVC
</footer>

</body>
</html>

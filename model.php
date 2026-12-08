 
<?php
// SDC310L Week 4 - Cart Model

function changeQuantity($id, $action) {
    $current = $_SESSION["cart"][$id] ?? 0;

    if ($action === "add" || $action === "increase") {
        $current = min(999, $current + 1);
    } elseif ($action === "decrease") {
        $current = max(0, $current - 1);
    } elseif ($action === "remove") {
        $current = 0;
    }

    if ($current === 0) {
        unset($_SESSION["cart"][$id]);
    } else {
        $_SESSION["cart"][$id] = $current;
    }
}

function getCartSummary($pdo) {
    $items = [];
    $subtotal = 0;
    $totalItems = 0;

    foreach ($_SESSION["cart"] as $id => $quantity) {
        $product = getProduct($pdo, $id);

        if (!$product || $quantity <= 0) {
            unset($_SESSION["cart"][$id]);
            continue;
        }

        $product["quantity"] = $quantity;
        $product["line_total"] =
            round($product["price"] * $quantity, 2);

        $items[] = $product;
        $subtotal += $product["line_total"];
        $totalItems += $quantity;
    }

    $subtotal = round($subtotal, 2);
    $tax = round($subtotal * 0.05, 2);
    $shipping = round($subtotal * 0.10, 2);
    $total = $subtotal + $tax + $shipping;

    return [
        "items" => $items,
        "count" => $totalItems,
        "subtotal" => $subtotal,
        "tax" => $tax,
        "shipping" => $shipping,
        "total" => $total
    ];
}

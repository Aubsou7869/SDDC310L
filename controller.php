
<?php
// SDC310L Week 4 - Controller

session_start();

require_once __DIR__ . "/products.php";
require_once __DIR__ . "/model.php";

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

if (!isset($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}

$error = "";

// Process submitted forms
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals(
        $_SESSION["csrf"],
        $_POST["csrf"] ?? ""
    )) {
        http_response_code(403);
        exit("Invalid form submission.");
    }

    $action = $_POST["action"] ?? "";

    $id = filter_var(
        $_POST["product_id"] ?? null,
        FILTER_VALIDATE_INT
    );

    // Shopping cart actions
    if (in_array($action, [
        "add", "increase", "decrease", "remove"
    ], true)) {

        if ($id && $id > 0 && getProduct($pdo, $id)) {
            changeQuantity($id, $action);
        }

        $returnTo = $_POST["return_to"] ?? "catalog";

        $page = ($returnTo === "cart")
            ? "cart.php"
            : "catalog.php";

        header("Location: " . $page);
        exit;
    }

    // Product management actions
    if (in_array($action, [
        "create", "update", "delete"
    ], true)) {

        try {
            if ($action === "delete") {
                if (!$id || $id < 1) {
                    throw new Exception("Invalid product ID.");
                }

                deleteProduct($pdo, $id);
                unset($_SESSION["cart"][$id]);

            } else {
                $name = trim(
                    $_POST["product_name"] ?? ""
                );

                $description = trim(
                    $_POST["description"] ?? ""
                );

                $priceInput = trim(
                    (string)($_POST["price"] ?? "")
                );

                if ($name === "" ||
                    strlen($name) > 100 ||
                    $description === "" ||
                    !preg_match(
                        '/^\d{1,8}(\.\d{1,2})?$/',
                        $priceInput
                    )) {
                    throw new Exception(
                        "Enter valid product information."
                    );
                }

                $price = (float)$priceInput;

                if ($action === "create") {
                    addProduct(
                        $pdo, $name, $description, $price
                    );
                } else {
                    if (!$id || $id < 1) {
                        throw new Exception("Invalid product ID.");
                    }

                    updateProduct(
                        $pdo, $id, $name,
                        $description, $price
                    );
                }
            }

            header("Location: manage_products.php?saved=1");
            exit;

        } catch (Exception $ex) {
            $error = $ex->getMessage();
        }
    }
}

// Prepare data for views
$products = getProducts($pdo);
$cartSummary = getCartSummary($pdo);

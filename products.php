
<?php
// SDC310L Week 3 - Product Database Functions

require_once __DIR__ . "/db.php";

// Read all products
function getProducts($pdo) {
    $stmt = $pdo->query(
        "SELECT * FROM products ORDER BY product_id"
    );
    return $stmt->fetchAll();
}

// Read one product
function getProduct($pdo, $id) {
    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE product_id = ?"
    );
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Create a product
function addProduct($pdo, $name, $description, $price) {
    $stmt = $pdo->prepare(
        "INSERT INTO products
        (product_name, description, price)
        VALUES (?, ?, ?)"
    );
    return $stmt->execute([$name, $description, $price]);
}

// Update a product
function updateProduct($pdo, $id, $name, $description, $price) {
    $stmt = $pdo->prepare(
        "UPDATE products
         SET product_name = ?,
             description = ?,
             price = ?
         WHERE product_id = ?"
    );
    return $stmt->execute([
        $name, $description, $price, $id
    ]);
}

// Delete a product
function deleteProduct($pdo, $id) {
    $stmt = $pdo->prepare(
        "DELETE FROM products WHERE product_id = ?"
    );
    return $stmt->execute([$id]);
}
?>

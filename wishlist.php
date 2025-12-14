<?php
session_start();
include 'db.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

if (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    // Check if already in wishlist
    $stmt = $conn->prepare("SELECT * FROM wishlist WHERE customer_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $customer_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        // Add to wishlist
        $stmt = $conn->prepare("INSERT INTO wishlist (customer_id, product_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $customer_id, $product_id);
        $stmt->execute();
    }

    header("Location: products.php");
    exit();
}
?>

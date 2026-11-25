<?php
session_start();
include('../config.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$product_id = (int)($_POST['product_id'] ?? 0);
$quantity = max(1, (int)($_POST['quantity'] ?? 1));
$size = trim($_POST['size'] ?? '');

// Name, image and price come from the database, never from the browser
$product = mysqli_fetch_assoc(mysqli_stmt_get_result(db_exec($con, "SELECT name, price, image FROM products WHERE id = ?", 'i', [$product_id])));
if (!$product || $size === '') {
    http_response_code(400);
    exit;
}

$price = (float)str_replace(['Rp', '.', ','], '', $product['price']);
$subtotal = $price * $quantity;

db_exec($con, "INSERT INTO cart (user_id, product_id, image, product_name, product_size, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?, ?, ?, ?)", 'iisssidd', [$user_id, $product_id, $product['image'], $product['name'], $size, $quantity, $price, $subtotal]);

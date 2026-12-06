<?php
session_start();
include('../config.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

$cart_id = (int)($_POST['cart_id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];
$quantity = max(1, (int)($_POST['quantity'] ?? 1));

// Only touch rows that belong to the logged-in user; price comes from the stored cart row
$cartItem = mysqli_fetch_assoc(mysqli_stmt_get_result(db_exec($con, "SELECT c.price, p.quantity AS stock FROM cart c LEFT JOIN products p ON p.id = c.product_id WHERE c.id = ? AND c.user_id = ?", 'ii', [$cart_id, $user_id])));
if (!$cartItem) {
    http_response_code(404);
    exit;
}

// Never above the stock that is left (at least 1, so the row stays valid)
$quantity = min($quantity, max(1, (int)$cartItem['stock']));
$subtotal = $cartItem['price'] * $quantity;
db_exec($con, "UPDATE cart SET quantity = ?, subtotal = ? WHERE id = ? AND user_id = ?", 'idii', [$quantity, $subtotal, $cart_id, $user_id]);

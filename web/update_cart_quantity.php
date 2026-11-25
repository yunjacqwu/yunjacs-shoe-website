<?php
session_start();
include('../config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $cart_id = (int)$_POST['cart_id'];
    $user_id = (int)$_SESSION['user_id'];
    $quantity = max(1, (int)$_POST['quantity']);

    // Only touch rows that belong to the logged-in user; price comes from the stored cart row
    $cartItem = mysqli_fetch_assoc(mysqli_stmt_get_result(db_exec($con, "SELECT price FROM cart WHERE id = ? AND user_id = ?", 'ii', [$cart_id, $user_id])));
    if ($cartItem) {
        $subtotal = $cartItem['price'] * $quantity;
        db_exec($con, "UPDATE cart SET quantity = ?, subtotal = ? WHERE id = ? AND user_id = ?", 'idii', [$quantity, $subtotal, $cart_id, $user_id]);
    }
}

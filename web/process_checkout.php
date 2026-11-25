<?php
session_start();
include('../config.php');

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: ../login.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$address = trim($_POST['address'] ?? '');
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$user_id = (int)$_SESSION['user_id'];

// Validate phone and email
if (!preg_match('/^\d{12,13}$/', $phone)) {
    die('Phone number must be 12 to 13 digits.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/@gmail\.com$/i', $email)) {
    die('Email must be a gmail.com address.');
}

if ($name === '' || $address === '') {
    die('Name and address are required.');
}

// Create all orders and clear the cart together, or not at all
mysqli_begin_transaction($con);
try {
    $cartRows = mysqli_stmt_get_result(db_exec($con, "SELECT * FROM cart WHERE user_id = ?", 'i', [$user_id]));
    while ($cartItem = mysqli_fetch_assoc($cartRows)) {
        // Reserve stock; the WHERE clause fails the whole checkout if it is short
        $stock = db_exec($con, "UPDATE products SET quantity = quantity - ? WHERE id = ? AND quantity >= ?", 'iii', [$cartItem['quantity'], $cartItem['product_id'], $cartItem['quantity']]);
        if (mysqli_stmt_affected_rows($stock) !== 1) {
            throw new RuntimeException('Stock not enough for product ' . $cartItem['product_id']);
        }
        db_exec($con, "INSERT INTO orders (user_id, product_id, quantity, subtotal, name, address, phone, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?)", 'iiidssss', [$user_id, $cartItem['product_id'], $cartItem['quantity'], $cartItem['subtotal'], $name, $address, $phone, $email]);
    }
    db_exec($con, "DELETE FROM cart WHERE user_id = ?", 'i', [$user_id]);
    mysqli_commit($con);
    echo "Checkout completed successfully!";
} catch (Throwable $e) {
    mysqli_rollback($con);
    http_response_code(409);
    echo "Checkout failed: some items are out of stock or could not be saved. Please review your cart.";
}

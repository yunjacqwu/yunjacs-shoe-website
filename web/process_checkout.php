<?php
session_start();
include('../config.php');

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: ../login.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$input = [
    'name'           => trim($_POST['name'] ?? ''),
    'phone'          => trim($_POST['phone'] ?? ''),
    'email'          => trim($_POST['email'] ?? ''),
    'address'        => trim($_POST['address'] ?? ''),
    'city'           => trim($_POST['city'] ?? ''),
    'province'       => trim($_POST['province'] ?? ''),
    'postal_code'    => trim($_POST['postal_code'] ?? ''),
    'notes'          => trim($_POST['notes'] ?? ''),
    'payment_method' => $_POST['payment_method'] ?? '',
];

// Validate on the server too; the browser checks on the form are only a convenience
$errors = [];
if ($input['name'] === '' || mb_strlen($input['name']) > 100) $errors[] = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
if (!preg_match('/^\d{10,13}$/', $input['phone'])) $errors[] = 'Nomor telepon harus 10 sampai 13 angka.';
if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($input['email']) > 255) $errors[] = 'Format email tidak valid.';
if ($input['address'] === '' || mb_strlen($input['address']) > 255) $errors[] = 'Alamat wajib diisi (maksimal 255 karakter).';
if ($input['city'] === '' || mb_strlen($input['city']) > 100) $errors[] = 'Kota wajib diisi.';
if ($input['province'] === '' || mb_strlen($input['province']) > 100) $errors[] = 'Provinsi wajib diisi.';
if (!preg_match('/^\d{5}$/', $input['postal_code'])) $errors[] = 'Kode pos harus 5 angka.';
if (mb_strlen($input['notes']) > 500) $errors[] = 'Catatan maksimal 500 karakter.';
if (!in_array($input['payment_method'], ['cod', 'bank', 'mbanking'], true)) $errors[] = 'Pilih metode pembayaran.';

function back_to_checkout($errors, $input) {
    $_SESSION['checkout_errors'] = $errors;
    $_SESSION['checkout_old'] = $input;
    header('location: checkout.php');
    exit;
}

if ($errors) {
    back_to_checkout($errors, $input);
}

// Create all orders and clear the cart together, or not at all
mysqli_begin_transaction($con);
try {
    $cartRows = mysqli_stmt_get_result(db_exec($con, "SELECT * FROM cart WHERE user_id = ?", 'i', [$user_id]));
    $items = [];
    foreach ($cartRows as $row) {
        $items[] = $row;
    }
    if (!$items) {
        throw new RuntimeException('empty cart');
    }

    // Twelve-digit order code (yymmdd + 6 random digits), unique per checkout
    for ($try = 0; ; $try++) {
        $code = date('ymd') . sprintf('%06d', random_int(0, 999999));
        $exists = mysqli_fetch_row(mysqli_stmt_get_result(db_exec($con, "SELECT 1 FROM orders WHERE order_code = ? LIMIT 1", 's', [$code])));
        if (!$exists) break;
        if ($try >= 5) throw new RuntimeException('no free order code');
    }

    foreach ($items as $cartItem) {
        // Reserve stock; the WHERE clause fails the whole checkout if it is short
        $stock = db_exec($con, "UPDATE products SET quantity = quantity - ? WHERE id = ? AND quantity >= ?", 'iii', [$cartItem['quantity'], $cartItem['product_id'], $cartItem['quantity']]);
        if (mysqli_stmt_affected_rows($stock) !== 1) {
            throw new RuntimeException('Stock not enough for product ' . $cartItem['product_id']);
        }
        db_exec(
            $con,
            "INSERT INTO orders (order_code, user_id, product_id, quantity, subtotal, name, address, city, province, postal_code, phone, email, notes, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            'siiidsssssssss',
            [$code, $user_id, $cartItem['product_id'], $cartItem['quantity'], $cartItem['subtotal'], $input['name'], $input['address'], $input['city'], $input['province'], $input['postal_code'], $input['phone'], $input['email'], $input['notes'], $input['payment_method']]
        );
    }
    db_exec($con, "DELETE FROM cart WHERE user_id = ?", 'i', [$user_id]);
    mysqli_commit($con);
} catch (Throwable $e) {
    mysqli_rollback($con);
    back_to_checkout(['Pesanan belum bisa dibuat: stok ada yang tidak cukup atau keranjang kosong. Periksa keranjangmu lalu coba lagi.'], $input);
}

header('location: order-success.php?code=' . urlencode($code));
exit;

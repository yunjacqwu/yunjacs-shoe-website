<?php
session_start();
include('../config.php');

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: ../login.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$provinces = include __DIR__ . '/includes/provinces.php';
$input = [
    'first_name'      => trim($_POST['first_name'] ?? ''),
    'last_name'       => trim($_POST['last_name'] ?? ''),
    'company'         => trim($_POST['company'] ?? ''),
    'address'         => trim($_POST['address'] ?? ''),
    'country'         => trim($_POST['country'] ?? ''),
    'province'        => trim($_POST['province'] ?? ''),
    'city'            => trim($_POST['city'] ?? ''),
    'postal_code'     => trim($_POST['postal_code'] ?? ''),
    'email'           => trim($_POST['email'] ?? ''),
    'phone'           => trim($_POST['phone'] ?? ''),
    'ship_different'  => !empty($_POST['ship_different']) ? '1' : '',
    'ship_address'    => trim($_POST['ship_address'] ?? ''),
    'ship_province'   => trim($_POST['ship_province'] ?? ''),
    'ship_city'       => trim($_POST['ship_city'] ?? ''),
    'ship_postal_code' => trim($_POST['ship_postal_code'] ?? ''),
    'notes'           => trim($_POST['notes'] ?? ''),
    'payment_method'  => $_POST['payment_method'] ?? '',
];

// Validate on the server too; the browser checks on the form are only a convenience
$fullName = trim($input['first_name'] . ' ' . $input['last_name']);
$errors = [];
if ($input['first_name'] === '' || mb_strlen($fullName) > 100) $errors[] = 'Nama depan wajib diisi (nama lengkap maksimal 100 karakter).';
if (mb_strlen($input['company']) > 100) $errors[] = 'Nama perusahaan maksimal 100 karakter.';
if (!preg_match('/^\d{10,13}$/', $input['phone'])) $errors[] = 'Nomor telepon harus 10 sampai 13 angka.';
if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($input['email']) > 255) $errors[] = 'Format email tidak valid.';
if ($input['address'] === '' || mb_strlen($input['address']) > 255) $errors[] = 'Alamat wajib diisi (maksimal 255 karakter).';
if ($input['country'] !== 'Indonesia') $errors[] = 'Pengiriman saat ini hanya ke Indonesia.';
if (!in_array($input['province'], $provinces, true)) $errors[] = 'Pilih provinsi.';
if ($input['city'] === '' || mb_strlen($input['city']) > 100) $errors[] = 'Kota wajib diisi.';
if (!preg_match('/^\d{5}$/', $input['postal_code'])) $errors[] = 'Kode pos harus 5 angka.';
if ($input['ship_different']) {
    if ($input['ship_address'] === '' || mb_strlen($input['ship_address']) > 255) $errors[] = 'Alamat pengiriman wajib diisi (maksimal 255 karakter).';
    if (!in_array($input['ship_province'], $provinces, true)) $errors[] = 'Pilih provinsi pengiriman.';
    if ($input['ship_city'] === '' || mb_strlen($input['ship_city']) > 100) $errors[] = 'Kota pengiriman wajib diisi.';
    if (!preg_match('/^\d{5}$/', $input['ship_postal_code'])) $errors[] = 'Kode pos pengiriman harus 5 angka.';
}
if (mb_strlen($input['notes']) > 500) $errors[] = 'Catatan maksimal 500 karakter.';
if (!in_array($input['payment_method'], ['cod', 'bank', 'mbanking'], true)) $errors[] = 'Pilih metode pembayaran.';

// The order ships to the billing address unless a different one was given
$ship = $input['ship_different']
    ? ['address' => $input['ship_address'], 'city' => $input['ship_city'], 'province' => $input['ship_province'], 'postal_code' => $input['ship_postal_code']]
    : ['address' => $input['address'], 'city' => $input['city'], 'province' => $input['province'], 'postal_code' => $input['postal_code']];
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
            "INSERT INTO orders (order_code, user_id, product_id, size, quantity, subtotal, name, company, address, city, province, postal_code, billing_address, billing_city, billing_province, billing_postal_code, phone, email, notes, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            'siisidssssssssssssss',
            [$code, $user_id, $cartItem['product_id'], $cartItem['product_size'], $cartItem['quantity'], $cartItem['subtotal'], $fullName, $input['company'], $ship['address'], $ship['city'], $ship['province'], $ship['postal_code'], $input['address'], $input['city'], $input['province'], $input['postal_code'], $input['phone'], $input['email'], $input['notes'], $input['payment_method']]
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

<?php
  session_start();
  if (!isset($_SESSION['login'])) {
    header('location: ../login.php');
    exit;
  }
  include('../config.php');
  include __DIR__ . '/includes/order-status.php';
  $user_id = (int)$_SESSION['user_id'];
  $code = $_GET['code'] ?? '';

  // Only the owner of the order can open it
  $lines = [];
  $rows = mysqli_stmt_get_result(db_exec(
    $con,
    "SELECT o.*, p.name AS product_name, p.image AS product_image FROM orders o LEFT JOIN products p ON p.id = o.product_id WHERE o.order_code = ? AND o.user_id = ? ORDER BY o.id ASC",
    'si',
    [$code, $user_id]
  ));
  foreach ($rows as $row) {
    $lines[] = $row;
  }
  if (!$lines) {
    header('location: orders.php');
    exit;
  }

  $first = $lines[0];
  $total = array_sum(array_column($lines, 'subtotal'));
  $status = order_status($first['status']);
  $methods = ['cod' => 'Cash On Delivery', 'bank' => 'Bank', 'mbanking' => 'MBanking'];
  $method = $methods[$first['payment_method']] ?? $first['payment_method'];
  $steps = [1 => 'Order received', 2 => 'Processing', 3 => 'On the way', 4 => 'Delivered'];
  $step = $status['step'];
  $place = fn($street, $city, $province, $zip) => $street . ', ' . trim($city . ', ' . $province . ' ' . $zip, ', ');
  $shippingAddress = $place($first['address'], $first['city'], $first['province'], $first['postal_code']);
  // Orders placed before the billing address was saved show their shipping address in both cards
  $billingAddress = $first['billing_address'] !== '' ? $place($first['billing_address'], $first['billing_city'], $first['billing_province'], $first['billing_postal_code']) : $shippingAddress;
  $money = fn($n) => 'Rp' . number_format($n, 0, ',', '.');
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SHOE | Order Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="dropdowncat.css" />
    <link rel="stylesheet" href="page-banner.css?v=<?= filemtime(__DIR__ . '/page-banner.css') ?>" />
    <link rel="stylesheet" href="account.css?v=<?= filemtime(__DIR__ . '/account.css') ?>" />
  </head>

  <body class="account-page">
    <?php $navActive = 'profile'; include __DIR__ . '/includes/header.php'; ?>

    <section id="page-header" class="account-banner">
      <h2>#OrderDetails</h2>
      <p>View your order status</p>
    </section>

    <main class="account-wrap">
      <?php $accountActive = 'orders'; include __DIR__ . '/includes/account-nav.php'; ?>

      <section class="account-card" aria-labelledby="details-title">
        <header class="details-head">
          <h2 id="details-title" class="account-card-title">Order Details</h2>
          <span class="details-meta"><?= htmlspecialchars(date('F j, Y', strtotime($first['created_at']))) ?></span>
          <span class="details-meta"><?= count($lines) ?> <?= count($lines) === 1 ? 'Product' : 'Products' ?></span>
          <a class="details-back" href="orders.php">Back to List</a>
        </header>

        <div class="details-body">
          <div class="details-top">
            <div class="address-box">
              <?php foreach (['Billing Address' => $billingAddress, 'Shipping Address' => $shippingAddress] as $title => $address) { ?>
              <section>
                <h3><?= $title ?></h3>
                <div class="address-content">
                  <p class="address-name"><?= htmlspecialchars($first['name']) ?></p>
                  <p class="address-line"><?= htmlspecialchars($address) ?></p>
                  <p class="address-label">Email</p>
                  <p><?= htmlspecialchars($first['email']) ?></p>
                  <p class="address-label">Phone</p>
                  <p><?= htmlspecialchars($first['phone']) ?></p>
                </div>
              </section>
              <?php } ?>
            </div>

            <div class="summary-box">
              <div class="summary-head">
                <div><span class="address-label">Order ID:</span><p>#<?= htmlspecialchars($first['order_code']) ?></p></div>
                <div><span class="address-label">Payment Method:</span><p><?= htmlspecialchars($method) ?></p></div>
              </div>
              <dl>
                <div><dt>Subtotal:</dt><dd><?= $money($total) ?></dd></div>
                <div><dt>Discount</dt><dd>No entry Voucer</dd></div>
                <div><dt>Shipping</dt><dd>Free</dd></div>
                <div class="summary-total"><dt>Total</dt><dd><?= $money($total) ?></dd></div>
              </dl>
            </div>
          </div>

          <ol class="tracker" aria-label="Order progress">
            <?php foreach ($steps as $n => $label) {
              $state = $n < $step ? 'done' : ($n === $step ? 'current' : 'todo');
            ?>
            <li class="<?= $state ?>"<?= $n === $step ? ' aria-current="step"' : '' ?>>
              <span class="tracker-dot"><?= $n < $step ? '<i class="fa-solid fa-check" aria-hidden="true"></i>' : sprintf('%02d', $n) ?></span>
              <span class="tracker-label"><?= $label ?></span>
            </li>
            <?php } ?>
          </ol>

          <table class="order-table lines-table">
            <thead>
              <tr>
                <th scope="col">Product</th>
                <th scope="col">Price</th>
                <th scope="col">Quantity</th>
                <th scope="col">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($lines as $l) { ?>
              <tr>
                <td data-label="Product" class="line-product">
                  <?php if ($l['product_image']) { ?><img src="../adminpanel/uploads/product/<?= htmlspecialchars($l['product_image']) ?>" alt="" /><?php } ?>
                  <span><?= htmlspecialchars($l['product_name'] ?? '(deleted product)') ?><?= $l['size'] !== '' ? '(' . htmlspecialchars($l['size']) . ')' : '' ?></span>
                </td>
                <td data-label="Price"><?= $money($l['subtotal'] / max(1, $l['quantity'])) ?></td>
                <td data-label="Quantity">x<?= (int)$l['quantity'] ?></td>
                <td data-label="Subtotal"><?= $money($l['subtotal']) ?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>

    <?php $footerStyle = 'margin-top: 60px;'; include __DIR__ . '/includes/footer.php'; ?>
    <?php include __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>

<?php
  session_start();

  if(!isset($_SESSION['login'])) {
      header('location: ../login.php');
      exit;
  }

  include('../config.php');
  $user_id = (int)$_SESSION['user_id'];
  $code = $_GET['code'] ?? '';

  // Only the owner of the order can see it
  $summary = mysqli_fetch_assoc(mysqli_stmt_get_result(db_exec(
      $con,
      "SELECT SUM(subtotal) AS amount, MIN(name) AS sender, MIN(payment_method) AS payment_method, MIN(status) AS status, MIN(created_at) AS created_at FROM orders WHERE order_code = ? AND user_id = ? GROUP BY order_code",
      'si',
      [$code, $user_id]
  )));
  if(!$summary) {
      header('location: shop.php');
      exit;
  }

  $methods = ['cod' => 'Cash On Delivery', 'bank' => 'Bank', 'mbanking' => 'MBanking'];
  $statuses = ['process' => 'Process'];
  $method = $methods[$summary['payment_method']] ?? $summary['payment_method'];
  $status = $statuses[$summary['status']] ?? ucfirst($summary['status']);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SHOE | Order Success</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="../css/montserrat.css" />
    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="checkout.css?v=<?= filemtime(__DIR__ . '/checkout.css') ?>" />
  </head>

  <body class="success-page">
    <main class="success-card-wrap">
      <div class="success-icon" aria-hidden="true"><i class="fa-solid fa-check"></i></div>
      <h1>Order Success!</h1>
      <p class="success-sub">Your order has been successfully done.</p>

      <section class="success-card" aria-label="Ringkasan pesanan">
        <div class="success-row success-amount">
          <span>Amount</span>
          <strong>Rp<?= number_format($summary['amount'], 0, ',', '.') ?></strong>
        </div>
        <div class="success-row">
          <span>Payment Status</span>
          <span class="success-badge"><?= htmlspecialchars($status) ?></span>
        </div>
        <hr />
        <dl>
          <div class="success-row"><dt>Ref Number</dt><dd><?= htmlspecialchars($code) ?></dd></div>
          <div class="success-row"><dt>Payment Method</dt><dd><?= htmlspecialchars($method) ?></dd></div>
          <div class="success-row"><dt>Payment Time</dt><dd><?= htmlspecialchars(date('M j, Y, H:i:s', strtotime($summary['created_at']))) ?></dd></div>
          <div class="success-row"><dt>Sender</dt><dd><?= htmlspecialchars($summary['sender']) ?></dd></div>
        </dl>
      </section>

      <div class="success-actions">
        <!-- The browser's print dialog can save the page as a PDF -->
        <button type="button" class="success-outline" onclick="window.print()"><i class="fa-solid fa-download" aria-hidden="true"></i> Get PDF Receipt</button>
        <a class="success-done" href="indexu.php">Done</a>
      </div>
    </main>
  </body>
</html>

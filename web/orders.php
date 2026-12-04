<?php
  session_start();
  if (!isset($_SESSION['login'])) {
    header('location: ../login.php');
    exit;
  }
  include('../config.php');
  $user_id = (int)$_SESSION['user_id'];
  $orders = mysqli_stmt_get_result(db_exec($con, "SELECT o.created_at, o.quantity, o.subtotal, o.address, p.name AS product_name FROM orders o LEFT JOIN products p ON p.id = o.product_id WHERE o.user_id = ? ORDER BY o.created_at DESC, o.id DESC", 'i', [$user_id]));
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>yunjac's | My Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
  </head>
  <body>
    <?php $navActive = 'orders'; include __DIR__ . '/includes/header.php'; ?>

    <section id="page-header" class="about-header">
      <h2>#MyOrders</h2>
      <p>Your purchase history.</p>
    </section>

    <section id="cart" class="section-p1">
      <table width="100%">
        <thead>
          <tr>
            <td>Date</td>
            <td>Product</td>
            <td>Quantity</td>
            <td>Subtotal</td>
            <td>Shipping Address</td>
          </tr>
        </thead>
        <tbody>
          <?php
          if (mysqli_num_rows($orders) > 0) {
            while ($o = mysqli_fetch_assoc($orders)) {
              echo '<tr>';
              echo '<td>' . htmlspecialchars($o['created_at']) . '</td>';
              echo '<td>' . htmlspecialchars($o['product_name'] ?? '(deleted product)') . '</td>';
              echo '<td>' . htmlspecialchars($o['quantity']) . '</td>';
              echo '<td>Rp' . number_format($o['subtotal'], 0, ',', '.') . '</td>';
              echo '<td>' . htmlspecialchars($o['address']) . '</td>';
              echo '</tr>';
            }
          } else {
            echo '<tr><td colspan="5" style="text-align: center; font-weight: bold;">You have no orders yet.</td></tr>';
          }
          ?>
        </tbody>
      </table>
    </section>
  </body>
</html>

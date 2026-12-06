<?php
  session_start();
  if (!isset($_SESSION['login'])) {
    header('location: ../login.php');
    exit;
  }
  include('../config.php');
  include __DIR__ . '/includes/order-status.php';
  $user_id = (int)$_SESSION['user_id'];

  // One list row per checkout (order_code)
  $perPage = 12;
  $totalOrders = (int)mysqli_fetch_row(mysqli_stmt_get_result(db_exec($con, "SELECT COUNT(DISTINCT order_code) FROM orders WHERE user_id = ?", 'i', [$user_id])))[0];
  $pages = max(1, (int)ceil($totalOrders / $perPage));
  $page = min($pages, max(1, (int)($_GET['page'] ?? 1)));
  $offset = ($page - 1) * $perPage;

  $orders = fetch_order_list($con, $user_id, $perPage, $offset);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SHOE | Order History</title>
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
      <h2>#OrderHistory</h2>
      <p>View your order status</p>
    </section>

    <main class="account-wrap">
      <?php $accountActive = 'orders'; include __DIR__ . '/includes/account-nav.php'; ?>

      <section class="account-card" aria-labelledby="history-title">
        <h2 id="history-title" class="account-card-title">Order History</h2>

        <table class="order-table">
          <thead>
            <tr>
              <th scope="col">Order ID</th>
              <th scope="col">Date</th>
              <th scope="col">Total</th>
              <th scope="col">Status</th>
              <th scope="col"><span class="visually-hidden">Actions</span></th>
            </tr>
          </thead>
          <tbody>
            <?php if ($totalOrders === 0) { ?>
            <tr><td colspan="5" class="order-empty">You have no orders yet. <a href="shop.php">Start shopping</a></td></tr>
            <?php } ?>
            <?php render_order_rows($orders); ?>
          </tbody>
        </table>

        <?php if ($pages > 1) { ?>
        <nav class="order-pagination" aria-label="Pages">
          <?php if ($page > 1) { ?><a class="arrow" href="?page=<?= $page - 1 ?>" aria-label="Previous page"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></a><?php } else { ?><span class="arrow disabled" aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span><?php } ?>
          <?php for ($i = 1; $i <= $pages; $i++) { ?>
            <?php if ($i === $page) { ?><span class="current" aria-current="page"><?= $i ?></span><?php } else { ?><a href="?page=<?= $i ?>"><?= $i ?></a><?php } ?>
          <?php } ?>
          <?php if ($page < $pages) { ?><a class="arrow" href="?page=<?= $page + 1 ?>" aria-label="Next page"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a><?php } else { ?><span class="arrow disabled" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span><?php } ?>
        </nav>
        <?php } ?>
      </section>
    </main>

    <?php $footerStyle = 'margin-top: 60px;'; include __DIR__ . '/includes/footer.php'; ?>
    <?php include __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>

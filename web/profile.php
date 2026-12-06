<?php
  session_start();
  if (!isset($_SESSION['login'])) {
    header('location: ../login.php');
    exit;
  }
  include('../config.php');
  include __DIR__ . '/includes/order-status.php';
  $user_id = (int)$_SESSION['user_id'];

  $user = mysqli_fetch_assoc(mysqli_stmt_get_result(db_exec($con, "SELECT name, phone, email, address, city, province, postal_code, role, avatar, billing_name, billing_email, billing_phone FROM users WHERE id = ?", 'i', [$user_id])));
  if (!$user) {
    header('location: ../logout.php');
    exit;
  }
  $orders = fetch_order_list($con, $user_id, 6);
  // Billing details start from the account's own until they are set in Settings
  $billName = $user['billing_name'] !== '' ? $user['billing_name'] : $user['name'];
  $billEmail = $user['billing_email'] !== '' ? $user['billing_email'] : $user['email'];
  $billPhone = $user['billing_phone'] !== '' ? $user['billing_phone'] : $user['phone'];
  $hasAddress = $user['address'] !== '';
  $place = trim($user['city'] . ', ' . $user['province'] . ' ' . $user['postal_code'], ', ');
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SHOE | Profile</title>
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
      <h2>#Profile</h2>
      <p>Set your profile for detail identity</p>
    </section>

    <main class="account-wrap">
      <?php $accountActive = 'profile'; include __DIR__ . '/includes/account-nav.php'; ?>

      <div class="account-stack">
        <div class="profile-top">
          <section class="account-card profile-card" aria-label="Profile">
            <?php if ($user['avatar'] !== '') { ?><img class="avatar" src="../uploads/avatars/<?= htmlspecialchars(rawurlencode($user['avatar'])) ?>" alt="" /><?php } else { ?><span class="avatar" aria-hidden="true"><?= htmlspecialchars(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></span><?php } ?>
            <h2><?= htmlspecialchars($user['name']) ?></h2>
            <p class="profile-role"><?= $user['role'] === 'admin' ? 'Admin' : 'Customer' ?></p>
            <a class="profile-link" href="settings.php">Edit Profile</a>
          </section>

          <section class="account-card billing-card" aria-label="Billing address">
            <p class="address-label">Billing Address</p>
            <h2><?= htmlspecialchars($billName) ?></h2>
            <?php if ($hasAddress) { ?>
            <p class="address-line"><?= htmlspecialchars($user['address']) ?><?= $place !== '' ? '<br />' . htmlspecialchars($place) : '' ?></p>
            <?php } else { ?>
            <p class="address-line">No billing address saved yet.</p>
            <?php } ?>
            <p class="billing-contact"><?= htmlspecialchars($billEmail) ?></p>
            <p class="billing-contact"><?= htmlspecialchars($billPhone) ?></p>
            <a class="profile-link" href="settings.php#billing"><?= $hasAddress ? 'Edit Address' : 'Add Address' ?></a>
          </section>
        </div>

        <section class="account-card" aria-labelledby="recent-title">
          <header class="details-head">
            <h2 id="recent-title" class="account-card-title">Recet Order History</h2>
            <a class="details-back" href="orders.php">View All</a>
          </header>

          <table class="order-table recent">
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
              <?php if (mysqli_num_rows($orders) === 0) { ?>
              <tr><td colspan="5" class="order-empty">You have no orders yet. <a href="shop.php">Start shopping</a></td></tr>
              <?php } ?>
              <?php render_order_rows($orders); ?>
            </tbody>
          </table>
        </section>
      </div>
    </main>

    <?php $footerStyle = 'margin-top: 60px;'; include __DIR__ . '/includes/footer.php'; ?>
    <?php include __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>

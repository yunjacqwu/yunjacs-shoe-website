<?php
  session_start();

  // Periksa apakah pengguna sudah login
  if(!isset($_SESSION['login'])) {
      header('location: ../login.php'); // Redirect ke halaman login jika belum login
      exit;
  }

  include('../config.php');
  $user_id = (int)$_SESSION['user_id'];

  // Cart items of the logged-in user
  $items = [];
  $total = 0;
  foreach(mysqli_stmt_get_result(db_exec($con, "SELECT * FROM cart WHERE user_id = ? ORDER BY id ASC", 'i', [$user_id])) as $row) {
      $items[] = $row;
      $total += $row['subtotal'];
  }

  // Errors and what the user typed come back from process_checkout.php through the session
  $errors = $_SESSION['checkout_errors'] ?? [];
  $old = $_SESSION['checkout_old'] ?? [];
  unset($_SESSION['checkout_errors'], $_SESSION['checkout_old']);

  // First visit: prefill from the account
  if(!$old) {
      $account = mysqli_fetch_assoc(mysqli_stmt_get_result(db_exec($con, "SELECT name, phone, email FROM users WHERE id = ?", 'i', [$user_id]))) ?: [];
      $old = ['name' => $account['name'] ?? '', 'phone' => $account['phone'] ?? '', 'email' => $account['email'] ?? '', 'payment_method' => 'cod'];
  }
  $val = function($key) use ($old) { return htmlspecialchars($old[$key] ?? ''); };
  $payment = $old['payment_method'] ?? 'cod';
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SHOE | Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="cart.css?v=<?= filemtime(__DIR__ . '/cart.css') ?>" />
    <link rel="stylesheet" href="checkout.css?v=<?= filemtime(__DIR__ . '/checkout.css') ?>" />
  </head>

  <body class="cart-page checkout-page">
    <header class="checkout-bar">
      <a class="checkout-back" href="cart.php"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i> Back to Cart</a>
      <a href="indexu.php" aria-label="SHOE, ke beranda"><img src="../img/shoe-logo.svg" alt="SHOE" width="150" height="61" /></a>
    </header>

    <main class="cart-wrap">
      <h1 class="checkout-title">Cart Summary</h1>

      <?php if(!$items) { ?>
      <p class="cart-empty">Anda belum memasukkan produk ke dalam keranjang.</p>
      <p class="checkout-empty-action"><a class="cart-btn" href="shop.php">Return to Shop</a></p>
      <?php } else { ?>

      <table class="cart-table">
        <thead>
          <tr>
            <th scope="col">Image</th>
            <th scope="col">Product</th>
            <th scope="col">Price</th>
            <th scope="col">Quantity</th>
            <th scope="col">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($items as $item) { ?>
          <tr>
            <td class="cart-image"><img src="../adminpanel/uploads/product/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>" /></td>
            <td class="cart-product" data-label="Product"><?= htmlspecialchars($item['product_name']) ?>(<?= htmlspecialchars($item['product_size']) ?>)</td>
            <td data-label="Price">Rp<?= number_format($item['price'], 0, ',', '.') ?></td>
            <td data-label="Quantity"><?= (int)$item['quantity'] ?></td>
            <td data-label="Subtotal">Rp<?= number_format($item['subtotal'], 0, ',', '.') ?></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>

      <form class="checkout-form" action="process_checkout.php" method="post" id="checkout-form">
        <?php if($errors) { ?>
        <div class="checkout-errors" role="alert">
          <p>Periksa lagi isian berikut:</p>
          <ul>
            <?php foreach($errors as $error) { ?>
            <li><?= htmlspecialchars($error) ?></li>
            <?php } ?>
          </ul>
        </div>
        <?php } ?>

        <h2>Billing Information</h2>
        <div class="field-grid">
          <div class="field span-2">
            <label for="name">Full name</label>
            <input type="text" id="name" name="name" value="<?= $val('name') ?>" placeholder="Your full name" maxlength="100" autocomplete="name" required />
          </div>
          <div class="field span-2">
            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" value="<?= $val('phone') ?>" placeholder="Phone number" inputmode="numeric" pattern="[0-9]{10,13}" maxlength="13" autocomplete="tel" required />
          </div>
          <div class="field span-4">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= $val('email') ?>" placeholder="Email address" maxlength="255" autocomplete="email" required />
          </div>
          <div class="field span-4">
            <label for="address">Street Address</label>
            <input type="text" id="address" name="address" value="<?= $val('address') ?>" placeholder="Street, house number, RT/RW" maxlength="255" autocomplete="street-address" required />
          </div>
          <div class="field span-2">
            <label for="city">City</label>
            <input type="text" id="city" name="city" value="<?= $val('city') ?>" placeholder="City" maxlength="100" autocomplete="address-level2" required />
          </div>
          <div class="field span-1">
            <label for="province">Province</label>
            <input type="text" id="province" name="province" value="<?= $val('province') ?>" placeholder="Province" maxlength="100" autocomplete="address-level1" required />
          </div>
          <div class="field span-1">
            <label for="postal_code">Postal code</label>
            <input type="text" id="postal_code" name="postal_code" value="<?= $val('postal_code') ?>" placeholder="12345" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" autocomplete="postal-code" required />
          </div>
        </div>

        <h2>Additional Info</h2>
        <div class="field">
          <label for="notes">Order Notes (Optional)</label>
          <textarea id="notes" name="notes" rows="4" maxlength="500" placeholder="Notes about your order, e.g. special notes for delivery"><?= $val('notes') ?></textarea>
        </div>

        <h2>Payment Method</h2>
        <fieldset class="payment-list">
          <legend class="visually-hidden">Payment Method</legend>
          <label><input type="radio" name="payment_method" value="cod"<?= $payment === 'cod' ? ' checked' : '' ?> /> Cash on Delivery</label>
          <label><input type="radio" name="payment_method" value="bank"<?= $payment === 'bank' ? ' checked' : '' ?> /> Bank</label>
          <label><input type="radio" name="payment_method" value="mbanking"<?= $payment === 'mbanking' ? ' checked' : '' ?> /> MBanking</label>
        </fieldset>

        <div class="cart-totals checkout-totals">
          <h3>Cart Totals</h3>
          <table>
            <tr>
              <th scope="row">Cart Subtotal</th>
              <td>Rp<?= number_format($total, 0, ',', '.') ?></td>
            </tr>
            <tr>
              <th scope="row">Shipping</th>
              <td>Free</td>
            </tr>
            <tr class="total">
              <th scope="row">Total</th>
              <td>Rp<?= number_format($total, 0, ',', '.') ?></td>
            </tr>
          </table>
          <button type="submit" class="cart-btn" id="place-order">Place Order</button>
        </div>
      </form>
      <?php } ?>
    </main>

    <?php $footerStyle = 'margin-top: 110px;'; include __DIR__ . '/includes/footer.php'; ?>

    <script>
      // One click only: stops a double submit from creating the order twice
      var form = document.getElementById('checkout-form');
      if (form) {
        form.addEventListener('submit', function () {
          var btn = document.getElementById('place-order');
          btn.disabled = true;
          btn.textContent = 'Memproses...';
        });
      }
    </script>
  </body>
</html>

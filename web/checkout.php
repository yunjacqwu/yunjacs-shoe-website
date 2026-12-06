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

  $provinces = include __DIR__ . '/includes/provinces.php';

  // First visit: prefill from the billing details saved in Settings (they start from the account's own)
  if(!$old) {
      $account = mysqli_fetch_assoc(mysqli_stmt_get_result(db_exec($con, "SELECT name, phone, email, address, city, province, postal_code, company, billing_name, billing_email, billing_phone FROM users WHERE id = ?", 'i', [$user_id]))) ?: [];
      [$first, $last] = array_pad(explode(' ', ($account['billing_name'] ?? '') ?: ($account['name'] ?? ''), 2), 2, '');
      $old = [
          'first_name' => $first, 'last_name' => $last, 'company' => $account['company'] ?? '',
          'address' => $account['address'] ?? '', 'country' => 'Indonesia', 'province' => $account['province'] ?? '', 'city' => $account['city'] ?? '', 'postal_code' => $account['postal_code'] ?? '',
          'email' => ($account['billing_email'] ?? '') ?: ($account['email'] ?? ''),
          'phone' => ($account['billing_phone'] ?? '') ?: ($account['phone'] ?? ''),
          'payment_method' => 'cod',
      ];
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
          <?php $bf = $old; $idp = ''; include __DIR__ . '/includes/billing-fields.php'; ?>
        </div>

        <input type="checkbox" id="ship_different" name="ship_different" value="1"<?= !empty($old['ship_different']) ? ' checked' : '' ?> />
        <label for="ship_different" class="ship-label">Ship to a different address</label>
        <div class="field-grid ship-fields">
          <div class="field span-4"><label for="ship_address">Shipping Street Address</label><input type="text" id="ship_address" name="ship_address" value="<?= $val('ship_address') ?>" placeholder="Street, house number, RT/RW" maxlength="255" autocomplete="shipping street-address" /></div>
          <div class="field"><label for="ship_province">States</label>
            <div class="select-wrap"><select id="ship_province" name="ship_province">
              <option value="">Selects</option>
              <?php foreach($provinces as $p) { ?><option value="<?= htmlspecialchars($p) ?>"<?= ($old['ship_province'] ?? '') === $p ? ' selected' : '' ?>><?= htmlspecialchars($p) ?></option><?php } ?>
            </select></div>
          </div>
          <div class="field span-2"><label for="ship_city">City</label><input type="text" id="ship_city" name="ship_city" value="<?= $val('ship_city') ?>" placeholder="City" maxlength="100" autocomplete="shipping address-level2" /></div>
          <div class="field"><label for="ship_postal_code">Zip Code</label><input type="text" id="ship_postal_code" name="ship_postal_code" value="<?= $val('ship_postal_code') ?>" placeholder="12345" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" autocomplete="shipping postal-code" /></div>
        </div>
        <hr class="billing-divider" />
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
      // The shipping fields are only required while "Ship to a different address" is ticked
      var shipBox = document.getElementById('ship_different');
      function syncShip() {
        ['ship_address', 'ship_province', 'ship_city', 'ship_postal_code'].forEach(function (id) { document.getElementById(id).required = shipBox.checked; });
      }
      if (shipBox) { shipBox.addEventListener('change', syncShip); syncShip(); }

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

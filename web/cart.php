<?php
  session_start();

  // Periksa apakah pengguna sudah login
  if(!isset($_SESSION['login'])) {
      header('location: ../login.php'); // Redirect ke halaman login jika belum login
      exit;
  }

  if (!isset($_SESSION['user_id'])) {
    echo "User ID is not set in the session";
    exit;
  }
  include('../config.php');
  $user_id = (int)$_SESSION['user_id'];

  // Cart items of the logged-in user, with the current stock of each product
  $queryCart = mysqli_stmt_get_result(db_exec($con, "SELECT c.*, p.quantity AS stock FROM cart c LEFT JOIN products p ON p.id = c.product_id WHERE c.user_id = ? ORDER BY c.id ASC", 'i', [$user_id]));
  $items = [];
  $total = 0;
  foreach($queryCart as $row) {
      $items[] = $row;
      $total += $row['subtotal'];
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SHOE | Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="dropdowncat.css" />
    <link rel="stylesheet" href="page-banner.css?v=<?= filemtime(__DIR__ . '/page-banner.css') ?>" />
    <link rel="stylesheet" href="cart.css?v=<?= filemtime(__DIR__ . '/cart.css') ?>" />
  </head>

  <body class="cart-page">
    <?php $navActive = 'cart'; include __DIR__ . '/includes/header.php'; ?>

    <section id="page-header">
      <h2>#Cart</h2>

      <p>Effortless Checkout. Shop with Confidence!</p>
    </section>

    <main class="cart-wrap">
      <a class="cart-btn" href="shop.php">Return to Shop</a>

      <table class="cart-table">
        <thead>
          <tr>
            <th scope="col">Remove</th>
            <th scope="col">Image</th>
            <th scope="col">Product</th>
            <th scope="col">Price</th>
            <th scope="col">Quantity</th>
            <th scope="col">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!$items) { ?>
          <tr>
            <td colspan="6" class="cart-empty">Anda belum memasukkan produk ke dalam keranjang.</td>
          </tr>
          <?php } ?>
          <?php foreach($items as $item) {
            $qty = (int)$item['quantity'];
            $max = max(1, (int)($item['stock'] ?? $qty));
          ?>
          <tr>
            <td class="cart-remove-cell">
              <button type="button" class="cart-remove" data-remove="<?= (int)$item['id'] ?>" aria-label="Hapus <?= htmlspecialchars($item['product_name']) ?> dari keranjang"><i class="fa-regular fa-circle-xmark" aria-hidden="true"></i></button>
            </td>
            <td class="cart-image"><img src="../adminpanel/uploads/product/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>" /></td>
            <td class="cart-product" data-label="Product"><?= htmlspecialchars($item['product_name']) ?>(<?= htmlspecialchars($item['product_size']) ?>)</td>
            <td data-label="Price">Rp<?= number_format($item['price'], 0, ',', '.') ?></td>
            <td data-label="Quantity">
              <div class="cart-qty" role="group" aria-label="Jumlah <?= htmlspecialchars($item['product_name']) ?>">
                <button type="button" data-cart-id="<?= (int)$item['id'] ?>" data-quantity="<?= $qty - 1 ?>" aria-label="Kurangi jumlah"<?= $qty <= 1 ? ' disabled' : '' ?>>&minus;</button>
                <output><?= $qty ?></output>
                <button type="button" data-cart-id="<?= (int)$item['id'] ?>" data-quantity="<?= $qty + 1 ?>" aria-label="Tambah jumlah"<?= $qty >= $max ? ' disabled' : '' ?>>+</button>
              </div>
            </td>
            <td data-label="Subtotal">Rp<?= number_format($item['subtotal'], 0, ',', '.') ?></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
      <p class="cart-msg" id="cart-msg" role="alert"></p>

      <div class="cart-bottom">
        <div class="cart-voucher">
          <h3>Apply Voucer</h3>
          <form class="voucher-row" id="voucher-form">
            <input type="text" id="voucher-input" placeholder="Enter Your Voucer" aria-label="Kode voucer" autocomplete="off" />
            <button type="submit" class="cart-btn">Apply</button>
          </form>
          <p class="voucher-msg" id="voucher-msg" role="status"></p>
        </div>

        <div class="cart-totals">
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
          <?php if($items) { ?>
          <a class="cart-btn" href="checkout.php">Proceed To Checkout</a>
          <?php } else { ?>
          <button type="button" class="cart-btn" disabled>Proceed To Checkout</button>
          <?php } ?>
        </div>
      </div>
    </main>

    <?php $footerStyle = 'margin-top: 110px;'; include __DIR__ . '/includes/footer.php'; ?>

    <?php include __DIR__ . '/includes/scripts.php'; ?>
    <script>
      (function () {
        var msg = document.getElementById('cart-msg');

        // Send one change to the server, then reload so the totals are recalculated there
        function send(url, params, button) {
          msg.textContent = '';
          if (button) button.disabled = true;
          fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams(params)
          }).then(function (response) {
            if (!response.ok) throw new Error('request failed');
            location.reload();
          }).catch(function () {
            msg.textContent = 'Gagal memperbarui keranjang. Coba lagi.';
            if (button) button.disabled = false;
          });
        }

        document.querySelectorAll('[data-remove]').forEach(function (btn) {
          btn.addEventListener('click', function () {
            send('remove_from_cart.php', { cart_id: btn.dataset.remove }, btn);
          });
        });

        document.querySelectorAll('.cart-qty button').forEach(function (btn) {
          btn.addEventListener('click', function () {
            send('update_cart_quantity.php', { cart_id: btn.dataset.cartId, quantity: btn.dataset.quantity }, btn);
          });
        });

        // Vouchers are not available yet; say so instead of doing nothing
        document.getElementById('voucher-form').addEventListener('submit', function (event) {
          event.preventDefault();
          document.getElementById('voucher-msg').textContent = 'Voucer belum tersedia saat ini.';
        });
      })();
    </script>
  </body>
</html>

<?php
  session_start();

  // Periksa apakah pengguna sudah login
  if(!isset($_SESSION['login'])) {
      header('location: ../login.php'); // Redirect ke halaman login jika belum login
      exit;
  }

  include('../config.php');

  $product = mysqli_fetch_assoc(mysqli_stmt_get_result(db_exec($con, "SELECT * FROM products WHERE name = ?", 's', [$_GET['name'] ?? ''])));
  if(!$product) {
      // Unknown or missing product name: back to the shop
      header('location: shop.php');
      exit;
  }
  $inStock = (int)$product['quantity'] > 0;

  // Featured products: the next 4 products after this one, wrapping around to the start
  $featured = [];
  foreach(mysqli_stmt_get_result(db_exec($con, "SELECT id, name, price, image FROM products WHERE id > ? ORDER BY id ASC LIMIT 4", 'i', [(int)$product['id']])) as $row) {
      $featured[] = $row;
  }
  if(count($featured) < 4) {
      foreach(mysqli_stmt_get_result(db_exec($con, "SELECT id, name, price, image FROM products WHERE id < ? ORDER BY id ASC LIMIT ?", 'ii', [(int)$product['id'], 4 - count($featured)])) as $row) {
          $featured[] = $row;
      }
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SHOE | <?= htmlspecialchars($product['name']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="dropdowncat.css" />
    <link rel="stylesheet" href="products.css?v=<?= filemtime(__DIR__ . '/products.css') ?>" />
    <link rel="stylesheet" href="detail.css?v=<?= filemtime(__DIR__ . '/detail.css') ?>" />
  </head>

  <body class="detail-page">
    <?php $navActive = ''; include __DIR__ . '/includes/header.php'; ?>

    <section id="detail" class="detail">
      <div class="detail-image">
        <img src="../adminpanel/uploads/product/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
      </div>

      <div class="detail-info">
        <p class="detail-breadcrumb"><a href="shop.php">Shop</a> / Detail</p>
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <p class="detail-price">Rp<?= htmlspecialchars($product['price']) ?></p>
        <p class="detail-stock">Stock Total: <?= htmlspecialchars($product['quantity']) ?></p>

        <div class="option-row">
          <span class="option-label" id="size-label">Size :</span>
          <div class="size-list" role="group" aria-labelledby="size-label">
            <?php for($i = 40; $i <= 44; $i++) { ?>
            <button type="button" class="size-btn" aria-pressed="false"><?= $i ?></button>
            <?php } ?>
          </div>
        </div>

        <div class="option-row">
          <span class="option-label" id="qty-label">Quantity :</span>
          <div class="qty" role="group" aria-labelledby="qty-label">
            <button type="button" class="qty-btn" id="decrease-btn" aria-label="Kurangi jumlah">&minus;</button>
            <input type="number" id="quantity-input" value="1" min="1" max="<?= htmlspecialchars($product['quantity']) ?>" readonly aria-label="Jumlah" />
            <button type="button" class="qty-btn" id="increase-btn" aria-label="Tambah jumlah">+</button>
          </div>
        </div>

        <button type="button" class="detail-cart-btn" id="add-to-cart-btn"<?= $inStock ? '' : ' disabled' ?>><?= $inStock ? 'Add To Cart' : 'Out of stock' ?></button>
        <p class="cart-msg" id="cart-msg" role="alert"></p>

        <h2 class="detail-heading">Product Details</h2>
        <div class="detail-description">
          <p><?= trim(htmlspecialchars($product['long_description'])) ?></p>
          <p><?= trim(htmlspecialchars($product['small_description'])) ?></p>
        </div>
      </div>
    </section>

    <?php if($featured) { ?>
    <section id="product1" class="detail-featured">
      <h2>Featured Products</h2>
      <p class="section-sub">Summer Collection New Morden Design</p>
      <div class="pro-container">
        <?php foreach($featured as $data) { ?>
        <a class="pro" href="product-detail.php?name=<?= htmlspecialchars(rawurlencode($data['name'])) ?>">
          <img src="../adminpanel/uploads/product/<?= htmlspecialchars($data['image']) ?>" alt="<?= htmlspecialchars($data['name']) ?>" />
          <div class="des">
            <h5><?= htmlspecialchars($data['name']) ?></h5>
            <h4>Rp<?= htmlspecialchars($data['price']) ?></h4>
          </div>
        </a>
        <?php } ?>
      </div>
    </section>
    <?php } ?>

    <?php $footerStyle = 'margin-top: 110px;'; include __DIR__ . '/includes/footer.php'; ?>

    <?php include __DIR__ . '/includes/scripts.php'; ?>
    <script>
      (function () {
        var productId = <?= (int)$product['id'] ?>;
        var sizeButtons = document.querySelectorAll('.size-btn');
        var input = document.getElementById('quantity-input');
        var cartBtn = document.getElementById('add-to-cart-btn');
        var msg = document.getElementById('cart-msg');
        var selected = null;

        // One size at a time; clicking the chosen size again clears it
        sizeButtons.forEach(function (btn) {
          btn.addEventListener('click', function () {
            if (selected) { selected.classList.remove('active'); selected.setAttribute('aria-pressed', 'false'); }
            if (selected === btn) { selected = null; return; }
            btn.classList.add('active');
            btn.setAttribute('aria-pressed', 'true');
            selected = btn;
            msg.textContent = '';
          });
        });

        document.getElementById('increase-btn').addEventListener('click', function () {
          var value = parseInt(input.value, 10), max = parseInt(input.max, 10);
          if (value < max) input.value = value + 1;
        });
        document.getElementById('decrease-btn').addEventListener('click', function () {
          var value = parseInt(input.value, 10), min = parseInt(input.min, 10);
          if (value > min) input.value = value - 1;
        });

        cartBtn.addEventListener('click', function () {
          if (!selected) { msg.textContent = 'Pilih ukuran dulu.'; return; }
          cartBtn.disabled = true;
          msg.textContent = '';
          var xhr = new XMLHttpRequest();
          xhr.open('POST', 'add_to_cart.php', true);
          xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
          xhr.onreadystatechange = function () {
            if (xhr.readyState !== 4) return;
            if (xhr.status === 200) {
              window.location.href = 'cart.php';
            } else {
              msg.textContent = 'Gagal menambahkan ke keranjang. Coba lagi.';
              cartBtn.disabled = false;
            }
          };
          xhr.send('product_id=' + productId + '&quantity=' + encodeURIComponent(input.value) + '&size=' + encodeURIComponent(selected.textContent.trim()));
        });
      })();
    </script>
  </body>
</html>

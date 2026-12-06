<?php
  session_start();

  // Periksa apakah pengguna sudah login
  if(!isset($_SESSION['login'])) {
      header('location: ../login.php'); // Redirect ke halaman login jika belum login
      exit;
  }

  include('../config.php');

  // 16 products per page (4 x 4, as in the Figma)
  $perPage = 16;
  $totalProducts = (int)mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM products"))[0];
  $totalPages = max(1, (int)ceil($totalProducts / $perPage));
  $page = min($totalPages, max(1, (int)($_GET['page'] ?? 1)));
  $offset = ($page - 1) * $perPage;
  $queryProduct = mysqli_stmt_get_result(db_exec($con, "SELECT id, name, price, image FROM products ORDER BY id ASC LIMIT ? OFFSET ?", 'ii', [$perPage, $offset]));
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SHOE | Shop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="dropdowncat.css" />
    <link rel="stylesheet" href="products.css?v=<?= filemtime(__DIR__ . '/products.css') ?>" />
    <link rel="stylesheet" href="page-banner.css?v=<?= filemtime(__DIR__ . '/page-banner.css') ?>" />
    <link rel="stylesheet" href="shop.css?v=<?= filemtime(__DIR__ . '/shop.css') ?>" />
  </head>

  <body class="shop-page">
    <?php $navActive = 'shop'; include __DIR__ . '/includes/header.php'; ?>

    <section id="page-header">
      <h2>#BuyItAtHome</h2>

      <p>Save more with coupons &amp; up to 40% off!</p>
    </section>

    <section id="shop1" class="section-p1">
      <?php if($totalProducts === 0) { ?>
      <p class="shop-empty">Belum ada produk.</p>
      <?php } else { ?>
      <div class="pro-container">
        <?php while($data = mysqli_fetch_assoc($queryProduct)) { ?>
        <a class="pro" href="product-detail.php?name=<?= htmlspecialchars(rawurlencode($data['name'])) ?>">
          <img src="../adminpanel/uploads/product/<?= htmlspecialchars($data['image']) ?>" alt="<?= htmlspecialchars($data['name']) ?>" />
          <div class="des">
            <h5><?= htmlspecialchars($data['name']) ?></h5>
            <h4>Rp<?= htmlspecialchars($data['price']) ?></h4>
          </div>
        </a>
        <?php } ?>
      </div>
      <?php } ?>
    </section>

    <?php if($totalPages > 1) { ?>
    <nav id="pagination" aria-label="Halaman produk">
      <?php if($page > 1) { ?>
      <a class="arrow" href="shop.php?page=<?= $page - 1 ?>" aria-label="Halaman sebelumnya"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></a>
      <?php } ?>
      <?php for($i = 1; $i <= $totalPages; $i++) { ?>
        <?php if($i === $page) { ?>
        <span class="current" aria-current="page"><?= $i ?></span>
        <?php } else { ?>
        <a href="shop.php?page=<?= $i ?>"><?= $i ?></a>
        <?php } ?>
      <?php } ?>
      <?php if($page < $totalPages) { ?>
      <a class="arrow" href="shop.php?page=<?= $page + 1 ?>" aria-label="Halaman berikutnya"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
      <?php } ?>
    </nav>
    <?php } ?>

    <?php $footerStyle = 'margin-top: 112px;'; include __DIR__ . '/includes/footer.php'; ?>

    <?php include __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>

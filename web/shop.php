<?php
  session_start();

  // Periksa apakah pengguna sudah login
  if(!isset($_SESSION['login'])) {
      header('location: ../login.php'); // Redirect ke halaman login jika belum login
      exit;
  }

  include('../config.php');
  $queryProduct = mysqli_query($con, "SELECT id, name, price, image FROM products");
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>yunjac's | Shop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="dropdowncat.css" />
  </head>

  <body>
    <?php $navActive = 'shop'; include __DIR__ . '/includes/header.php'; ?>

    <section id="page-header">
      <h2>#BuyItAtHome</h2>

      <p>Save more with coupons & up to 40% off!</p>
    </section>

    <section id="shop1" class="section-p1">
      <div class="pro-container">
        <?php while($data = mysqli_fetch_array($queryProduct)) { ?>
        <div class="pro" onclick="window.location.href='product-detail.php?name=<?php echo htmlspecialchars(rawurlencode($data['name'])); ?>';">
          <img src="../adminpanel/uploads/product/<?php echo htmlspecialchars($data['image']); ?>" alt="" />
          <div class="des">
            <span>yunjac's</span>
            <h5><?php echo htmlspecialchars($data['name']); ?></h5>
            <h4>Rp<?php echo htmlspecialchars($data['price']); ?></h4>
          </div>
        </div>
        <?php } ?>
      </div>
    </section>

    <section id="pagination" class="section-p1">
      <a href="#">1</a>
      <a href="#">2</a>
      <a href="#"><i class="fa-solid fa-arrow-right"></i></a>
    </section>

    <!-- <section id="newsletter" class="section-p1 section-m1">
      <div class="newstext">
        <h4>Sign Up For Newsletter</h4>
        <p>Get E-mail updates about out latest shop and <span>special offers.</span></p>
      </div>
      <button href="../register.php" class="normal">Sign Up here</button>
      <div class="form">
        <input type="text" placeholder="Your email address" />
      </div>
    </section> -->
    <?php $footerStyle = 'margin-top: 112px;'; include __DIR__ . '/includes/footer.php'; ?>

    <?php include __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>

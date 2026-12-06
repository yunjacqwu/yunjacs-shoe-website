<?php
  session_start();

  // Periksa apakah pengguna sudah login
  if(!isset($_SESSION['login'])) {
      header('location: ../login.php'); // Redirect ke halaman login jika belum login
      exit;
  }

  include('../config.php');
  $queryProductFirst = mysqli_query($con, "SELECT id, name, price, image FROM products LIMIT 8");
  $queryProductSecond = mysqli_query($con, "SELECT id, name, price, image FROM products LIMIT 8 OFFSET 8");
?>

<!DOCTYPE html>
<html lang="en"<?= isset($_GET['from']) ? ' class="arrive-hidden"' : '' ?>>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SHOE | Home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="dropdowncat.css" />
    <link rel="stylesheet" href="products.css?v=<?= filemtime(__DIR__ . '/products.css') ?>" />
    <link rel="stylesheet" href="home.css?v=<?= filemtime(__DIR__ . '/home.css') ?>" />
    <?php if(isset($_GET['from'])) { ?>
    <script>
      // Keep the page hidden until its CSS, images and icons have loaded, then fade it in.
      // The timeout is a fallback so a slow CDN can never leave the page invisible.
      (function () {
        function reveal() {
          document.documentElement.classList.remove('arrive-hidden');
          document.body.classList.add('arrive');
        }
        window.addEventListener('load', reveal);
        setTimeout(reveal, 3000);
      })();
    </script>
    <noscript><style>html.arrive-hidden body { opacity: 1; }</style></noscript>
    <?php } ?>
  </head>

  <body class="home-page">
    <?php $navActive = 'home'; include __DIR__ . '/includes/header.php'; ?>

    <section id="hero">
      <div class="hero-text">
        <p class="hero-eyebrow">Trade-in-Offer</p>
        <h1>Super value deals</h1>
        <h2>On all Sneakers</h2>
        <p class="hero-sub">Save more with coupons &amp; up to 40% off!</p>
        <a class="hero-btn" href="shop.php">Shop</a>
      </div>
      <img class="hero-caption" src="../img/home/yeezy-caption.png" alt="Yeezy Boost 350 V2" width="218" height="65" />
    </section>

    <section id="home1" class="home-section">
      <h2>Featured Products</h2>
      <p class="section-sub">Summer Collection</p>
      <div class="pro-container">
        <?php while($data = mysqli_fetch_array($queryProductFirst)) { ?>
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

    <section id="banner" class="promo-banner">
      <h4>Repair Service</h4>
      <h2>Up to <span class="promo-accent">40% off</span> - All Sneakers</h2>
      <a class="promo-btn" href="shop.php">Explore More</a>
    </section>

    <section id="product2" class="home-section">
      <h2>New Arrivals</h2>
      <p class="section-sub">Summer Collection</p>
      <div class="pro-container">
        <?php while($data = mysqli_fetch_array($queryProductSecond)) { ?>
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

    <section id="sm-banner" class="home-section">
      <div class="promo-box bg-airmax">
        <h4>Crazy deals</h4>
        <h2>Buy 1 get 1 free apparel</h2>
        <p>The best Sneakers in on sale at Shoe</p>
        <a class="promo-btn" href="shop.php">Learn More</a>
      </div>
      <div class="promo-box bg-travis">
        <h4>Springs/Summer</h4>
        <h2>Upcomming Season</h2>
        <p>The best Sneakers in on sale at Shoe</p>
        <a class="promo-btn" href="shop.php">Learn More</a>
      </div>
    </section>

    <section id="banner3" class="home-section">
      <a class="promo-tile bg-cool4" href="shop.php">
        <h3>SEASONAL SALE</h3>
        <p>Winter Collection -50% OFF</p>
      </a>
      <a class="promo-tile bg-kd14" href="shop.php">
        <h3>NEW FOOTWEAR COLLECTION</h3>
        <p>Spring / Summer 2023</p>
      </a>
      <a class="promo-tile bg-jordan6" href="shop.php">
        <h3>APPARELS</h3>
        <p>New Trendy Prints</p>
      </a>
    </section>

    <?php $footerStyle = 'margin-top: 110px;'; include __DIR__ . '/includes/footer.php'; ?>

    <?php include __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>

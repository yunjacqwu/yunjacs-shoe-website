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
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>yunjac's | Home</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <link rel="stylesheet" href="ustyle-page.css" />
    <link rel="stylesheet" href="dropdowncat.css" />
    
  </head>

  <body>
    <?php $navActive = 'home'; include __DIR__ . '/includes/header.php'; ?>

    <section id="hero">
      
      <h4>Trade-in-offer</h4>
      <h2>Super value deals</h2>
      <h1>On all Sneakers</h1>
      <p>Save more with coupons & up to 40% off!</p>
      <button class="submit" onclick="window.location.href='shop.php';">Shop Now</button>
    </section>

    <section id="home1" class="section-p1">
      <h2>Featured Products</h2>
      <p>Summer Collection</p>
      <div class="pro-container">
        <?php while($data = mysqli_fetch_array($queryProductFirst)) { ?>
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

    <section id="banner" class="section-m1">
      <h4>Repair Service</h4>
      <h2>Up to <span>40% off</span> - All Sneakers</h2>
      <button class="normal" onclick="window.location.href='shop.php';">Explore More</button>
    </section>

    <section id="product2" class="section-p1">
      <h2>New Arrivals</h2>
      <p>Summer Collection</p>
      <div class="pro-container">
        <?php while($data = mysqli_fetch_array($queryProductSecond)) { ?>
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

    <section id="sm-banner" class="section-p1">
      <div class="banner-box">
        <h4>Crazy deals</h4>
        <h2>Buy 1 get 1 free apparel</h2>
        <span>The best Sneakers in on sale at yunjac's</span>
        <button class="white" onclick="window.location.href='shop.php';">Learn More</button>
      </div>
      <div class="banner-box banner-box2">
        <h4>Spring/Summer</h4>
        <h2>Upcomming Season</h2>
        <span>The best Sneakers in on sale at yunjac's</span>
        <button class="white" onclick="window.location.href='shop.php';">Collection</button>
      </div>
    </section>

    <section id="banner3">
      <div class="banner-box">
        <h2>SEASONAL SALE</h2>
        <h3>Winter Collection -50% 0FF</h3>
      </div>
      <div class="banner-box banner-box2">
        <h2>NEW FOOTWEAR COLLECTION</h2>
        <h3>Spring / Summer 2023</h3>
      </div>
      <div class="banner-box banner-box3">
        <h2>APPARELS</h2>
        <h3>New Trendy Prints</h3>
      </div>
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
    <?php $footerStyle = 'margin-top: 110px;'; include __DIR__ . '/includes/footer.php'; ?>

    <?php include __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>

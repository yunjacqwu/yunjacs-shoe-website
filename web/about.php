<?php
  session_start();

  // Periksa apakah pengguna sudah login
  if(!isset($_SESSION['login'])) {
      header('location: ../login.php'); // Redirect ke halaman login jika belum login
      exit;
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>yunjac's | About</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="dropdowncat.css" />
    <link rel="stylesheet" href="page-banner.css?v=<?= filemtime(__DIR__ . '/page-banner.css') ?>" />
    <link rel="stylesheet" href="about.css?v=<?= filemtime(__DIR__ . '/about.css') ?>" />
  </head>

  <body class="about-page">
    <?php $navActive = 'about'; include __DIR__ . '/includes/header.php'; ?>

    <section id="page-header">
      <h2>#KnowUs</h2>

      <p>Experience the Difference of Our Trusted Brand</p>
    </section>

    <main class="about-wrap">
      <!-- Feature rows: text and photo swap sides -->
      <section class="feature feature-text-left">
        <div class="feature-text">
          <h3><span aria-hidden="true">🔥</span> Always On-Trend</h3>
          <p>Stay updated with the latest drops and timeless staples—carefully selected so you don’t have to scroll for hours.</p>
        </div>
        <div class="feature-photo photo-1"><img src="../img/about/ab%201.jpg" alt="" /></div>
      </section>

      <section class="feature feature-text-right">
        <div class="feature-photo photo-2"><img src="../img/about/ab%202.jpg" alt="" /></div>
        <div class="feature-text">
          <h3><span aria-hidden="true">⚡</span> Smooth Experience</h3>
          <p>From browsing to checkout, everything’s built to be fast, simple, and stress-free.</p>
        </div>
      </section>

      <section class="feature feature-text-left">
        <div class="feature-text">
          <h3><span aria-hidden="true">📦</span> Fast &amp; Reliable Delivery</h3>
          <p>What you see is what you get—authentic products, ready to ship, tracked to your door.</p>
          <p>Fresh drops. Clean visuals. Easy checkouts.<br />No loud branding. No fake scarcity.<br />Just sneakers, delivered right.</p>
          <a class="shop-btn" href="shop.php">Shop</a>
        </div>
        <div class="feature-photo photo-3"><img src="../img/about/ab%203.jpg" alt="" /></div>
      </section>
    </main>

    <section class="testimonials" aria-labelledby="testimonials-title">
      <div class="testimonials-inner">
        <h3 id="testimonials-title">Testimonials</h3>
        <div class="review-row">
          <?php foreach (['B' => 'brian', 'K' => 'ken', 'L' => 'lluv'] as $initial => $name) { ?>
          <article class="review">
            <div class="review-head">
              <span class="review-avatar" aria-hidden="true"><?= $initial ?></span>
              <div class="review-who">
                <strong><?= htmlspecialchars($name) ?></strong>
                <span>Customer</span>
              </div>
              <div class="review-stars" aria-label="5 out of 5 stars">
                <i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i>
              </div>
            </div>
            <p>Pellentesque eu nibh eget mauris congue mattis mattis nec tellus. Phasellus imperdiet elit eu magna dictum, bibendum cursus velit sodales. Donec sed neque eget</p>
          </article>
          <?php } ?>
        </div>
      </div>
    </section>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <?php include __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>

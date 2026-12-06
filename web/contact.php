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
    <title>yunjac's | Contact</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="dropdowncat.css" />
    <link rel="stylesheet" href="page-banner.css?v=<?= filemtime(__DIR__ . '/page-banner.css') ?>" />
    <link rel="stylesheet" href="contact.css?v=<?= filemtime(__DIR__ . '/contact.css') ?>" />
  </head>

  <body class="contact-page">
    <?php $navActive = 'contact'; include __DIR__ . '/includes/header.php'; ?>

    <section id="page-header">
      <h2>#let’s_talk</h2>

      <p>LEAVE A MESSAGE. We love to hear from you!</p>
    </section>

    <main class="contact-wrap">
      <section class="contact-intro">
        <span class="eyebrow">get in touch</span>
        <h2>Visit one of our agency locations or contact us today</h2>
      </section>

      <h3 class="block-title">Leave a message</h3>
      <section class="message-card">
        <h2>We love to hear from you</h2>
        <form action="" method="post">
          <div class="field-row"><input type="text" placeholder="Your Name" aria-label="Your Name" /></div>
          <div class="field-row"><input type="email" placeholder="E-mail" aria-label="E-mail" /></div>
          <div class="field-row"><input type="text" placeholder="Subject" aria-label="Subject" /></div>
          <div class="message-box">
            <textarea placeholder="Your Message" aria-label="Your Message"></textarea>
            <button class="submit" type="submit">Submit</button>
          </div>
        </form>
      </section>

      <section class="office">
        <div class="office-info">
          <h3>Head Office</h3>
          <ul>
            <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>Jl. H. Alim No.59, RT.002/RW.002, Larangan Sel., Kec. Larangan, Kota Tangerang, Banten 15154</span></li>
            <li><i class="fa-solid fa-phone" aria-hidden="true"></i><span>+62 812-3456-7890</span></li>
            <li><i class="fa-solid fa-clock" aria-hidden="true"></i><span>Monday to Saturday: 9.00am to 16.00pm</span></li>
          </ul>
        </div>
        <div class="map">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d991.5370156977594!2d106.72980850118005!3d-6.244210081199828!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f1e5451f4c11%3A0x6e6cf29270b0cc18!2srumah%20pepri!5e0!3m2!1sid!2sid!4v1719071465847!5m2!1sid!2sid"
            width="600"
            height="300"
            style="border: 0"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Map of our head office"
          ></iframe>
        </div>
      </section>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <?php include __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>

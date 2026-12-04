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
  </head>

  <body>
    <?php $navActive = 'contact'; include __DIR__ . '/includes/header.php'; ?>

    <section id="page-header" class="about-header">
      <h2>#let's_talk</h2>

      <p>LEAVE A MESSAGE, We love to hear from you!</p>
    </section>

    <section id="contact-details" class="section-p1">
      <div class="details">
        <span>GET IN TOUCH</span>
        <h2>Visit one of our agency locations or contact us today</h2>
        <h3>Head Office</h3>
        <div>
          <li>
            <i class="fa-solid fa-map-location-dot"></i>
            <p>Jl. H. Alim No.59, RT.002/RW.002, Larangan Sel., Kec. Larangan, Kota Tangerang, Banten 15154</p>
          </li>
          <li>
            <i class="fa-solid fa-envelope"></i>
            <p>contact@example.com</p>
          </li>
          <li>
            <i class="fa-solid fa-phone"></i>
            <p>contact@example.com</p>
          </li>
          <li>
            <i class="fa-solid fa-clock"></i>
            <p>Monday to Saturday: 9.00am to 16.00pm</p>
          </li>
        </div>
      </div>
      <div class="map">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d991.5370156977594!2d106.72980850118005!3d-6.244210081199828!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f1e5451f4c11%3A0x6e6cf29270b0cc18!2srumah%20pepri!5e0!3m2!1sid!2sid!4v1719071465847!5m2!1sid!2sid"
          width="600"
          height="450"
          style="border: 0"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
        ></iframe>
      </div>
    </section>

    <section id="form-details">
      <form action="">
        <span>LEAVE A MESSAGE</span>
        <h2>We love to hear from you</h2>
        <input type="text" placeholder="Your Name" />
        <input type="text" placeholder="E-mail" />
        <input type="text" placeholder="Subject" />
        <textarea name="" id="" cols="30" rows="10" placeholder="Your Message"></textarea>
        <button class="submit">Submit</button>
      </form>

      <div class="people">
        <div>
          <img src="../img/people/1.png" alt="" />
          <p>
            <span>M.Andika A</span> Senior Marketing Manager <br />
            Phone: +62877 0000 0000 <br />E-mail: contact@example.com
          </p>
        </div>
        <div>
          <img src="../img/people/2.png" alt="" />
          <p>
            <span>M.Febriansyah</span> Senior Marketing Manager <br />
            Phone: +62877 0000 0000 <br />E-mail: contact@example.com
          </p>
        </div>
        <div>
          <img src="../img/people/3.png" alt="" />
          <p>
            <span>Grilly Billy</span> Support System <br />
            Phone: +62877 0000 0000 <br />E-mail: contact@example.com
          </p>
        </div>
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
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <?php include __DIR__ . '/includes/scripts.php'; ?>
  </body>
</html>

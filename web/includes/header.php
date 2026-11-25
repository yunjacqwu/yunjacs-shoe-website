<?php // Shared storefront header. Set $navActive before including. ?>

    <section id="header"style="padding-top: 12px; padding-bottom: 12px;">
      <a href="indexu.php">
        <img src="../img/shoe-logo.svg" class="logo" alt="SHOE" style="padding-left: 20px; width: 120px; height: auto;" />
      </a>
      <div>
        <ul id="navbar">
          <li><a class="<?= ($navActive ?? '') === 'home' ? 'active' : '' ?>" href="indexu.php">Home</a></li>
          <li><a class="<?= ($navActive ?? '') === 'shop' ? 'active' : '' ?>" href="shop.php">Shop</a></li>
          <li class="dropdown">
            <a href="#" class="dropbtn" id="categoryBtn">Category</a>
            <div class="dropdown-content" id="categoryDropdown">
              <!-- Tempat untuk menampilkan daftar kategori -->
              <?php 
              include_once "../config.php";

              $query = "SELECT name FROM categories";
              $result = mysqli_query($con,$query);

              if(mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                  echo '<a href="#">' . $row["name"] . '</a>';
                }
              } else {
                echo "No Categories Found!";
              }
              ?>
            </div>
          </li>
          <li><a class="<?= ($navActive ?? '') === 'about' ? 'active' : '' ?>" href="about.php">About</a></li>
          <li><a class="<?= ($navActive ?? '') === 'contact' ? 'active' : '' ?>" href="contact.php">Contact</a></li>
          <li id="lg-bag">
            <a class="<?= ($navActive ?? '') === 'cart' ? 'active' : '' ?>" href="cart.php"><i class="fa-solid fa-bag-shopping"></i></a>
          </li>
          <li id="logout-dropdown">
            <a href="#"><i class="bi bi-person-circle"></i></a>
            <ul class="dropdown-menu">
              <li><a href="orders.php">My Orders</a></li>
              <li><a href="../logout.php" >Log Out</a></li>
            </ul>
          </li>
          <a href="#" id="close"><i class="fa-solid fa-xmark"></i></a>
        </ul>
      </div>
      <div id="mobile">
        <a href="cart.php"><i class="fa-solid fa-bag-shopping"></i></a>
        <i id="bar" class="fa-solid fa-bars"></i>
      </div>
    </section>

<?php
  session_start();

  // Periksa apakah pengguna sudah login
  if(!isset($_SESSION['login'])) {
      header('location: ../login.php'); // Redirect ke halaman login jika belum login
      exit;
  }

  include('../config.php');
  $name = htmlspecialchars($_GET['name']);
  $queryProduct = mysqli_stmt_get_result(db_exec($con, "SELECT * FROM products WHERE name = ?", 's', [$_GET['name']]));
  $product = mysqli_fetch_array($queryProduct);

  $queryProductFeatured = mysqli_query($con, "SELECT * FROM products");

  // Menghitung jumlah total produk
  $totalProducts = mysqli_num_rows($queryProductFeatured);

  // Mencari indeks produk yang sedang ditampilkan
  $currentProductIndex = 0;
  for ($i = 0; $i < $totalProducts; $i++) {
      if ($product['id'] == mysqli_fetch_array($queryProductFeatured)['id']) {
          $currentProductIndex = $i;
          break;
      }
  }

  // Mengatur indeks produk yang akan ditampilkan di featured product
  $featuredIndexes = array();
  for ($i = 1; $i <= 4; $i++) {
      $featuredIndex = ($currentProductIndex + $i) % $totalProducts;
      $featuredIndexes[] = $featuredIndex;
  }

  // Mengambil data produk yang akan ditampilkan di featured product
  $featuredProducts = array();
  foreach ($featuredIndexes as $index) {
      mysqli_data_seek($queryProductFeatured, $index);
      $featuredProducts[] = mysqli_fetch_array($queryProductFeatured);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>yunjac's | Detail</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="dropdowncat.css" />
    <script src="assets/js/jquery-3.7.1.min.js"></script>
  </head>

  <body>
    <?php $navActive = ''; include __DIR__ . '/includes/header.php'; ?>

    <section id="prodetails" class="section-p1 product_data">
      <div class="single-pro-image">
        <img src="../adminpanel/uploads/product/<?php echo htmlspecialchars($product['image']); ?>" width="100%" id="Mai00nImg" alt="" style="border-radius: 10px;" />
      </div>

      <div class="single-pro-details" style="padding-top: 10px;">
        <h6>Shop / Detail</h6>
        <h4 style="padding-bottom: 0px;padding-top: 30px;"><?php echo htmlspecialchars($product['name']); ?></h4>
        <h2 style="padding-top: 7px;padding-bottom: 25px;">Rp<?php echo htmlspecialchars($product['price']); ?></h2>
        <h5>Stock Total: <?php echo htmlspecialchars($product['quantity']); ?></h5>
        <div class="right">
          <div class="size">
            <p>Size :</p>
            <?php for($i = 40; $i <= 44; $i++): ?>
                <div class="psize" onclick="selectSize(this)"><?php echo htmlspecialchars($i); ?></div>
            <?php endfor; ?>
          </div>
          <div class="quantity">
            <p>Quantity</p>
            <button class="min" id="decrease-btn" onclick="decreaseQuantity()">-</button>
            <label for="quantity-input">
              <input type="number" id="quantity-input" value="1" min="1" max="<?php echo htmlspecialchars($product['quantity']); ?>" readonly />
            </label>
            <button class="plus" id="increase-btn" onclick="increaseQuantity()">+</button>
          </div>
        </div>
 
        <button class="submit" id="add-to-cart-btn" onclick="addToCart()">Add To Cart</button>

        <h4>Product Details</h4>
        <div class="description-scroll-box">
          <span><?php echo trim(htmlspecialchars($product['long_description'])); ?></span>
          <span><?php echo trim(htmlspecialchars($product['small_description'])); ?></span>
        </div>
      </div>
    </section>


    <section id="product1" class="section-p1">
      <h2>Featured Products</h2>
      <p>Summer Collection New Morden Design</p>
      <div class="pro-container">
        <?php foreach ($featuredProducts as $data){ ?>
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

    <script>
      var MainImg = document.getElementById("MainImg");
      var smallimg = document.getElementsByClassName("small-img");

      smallimg[0].onclick = function () {
        MainImg.src = smallimg[0].src;
      };
      smallimg[1].onclick = function () {
        MainImg.src = smallimg[1].src;
      };
      smallimg[2].onclick = function () {
        MainImg.src = smallimg[2].src;
      };
      smallimg[3].onclick = function () {
        MainImg.src = smallimg[3].src;
      };
    </script>

    <?php include __DIR__ . '/includes/scripts.php'; ?>
  <script>
    function increaseQuantity() {
      var input = document.getElementById("quantity-input");
      var value = parseInt(input.value);
      var max = parseInt(input.max);
      if (value < max) {
        input.value = value + 1;
      }
    }

    function decreaseQuantity() {
      var input = document.getElementById("quantity-input");
      var value = parseInt(input.value);
      var min = parseInt(input.min);
      if (value > min) {
        input.value = value - 1;
      }
    }
  </script>
  <script>
  let selectedSize = null;
  function selectSize(element) {
    if (element.classList.contains("active")) {
      element.classList.remove("active");
      selectedSize = null;
    } else {
      if (selectedSize) {
        selectedSize.classList.remove("active");
      }

      element.classList.add("active");
      selectedSize = element;
    }
  }
  </script>
  <script>
  function addToCart() {
        var productId = <?php echo (int)$product['id']; ?>;
        var quantity = document.getElementById("quantity-input").value;
        var size = selectedSize ? selectedSize.innerText : null;

        if (size) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "add_to_cart.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    window.location.href = "cart.php";
                }
            };
            xhr.send("product_id=" + productId + "&quantity=" + encodeURIComponent(quantity) + "&size=" + encodeURIComponent(size));
        } else {
            alert("Please select a size.");
        }
    }
  </script>

    
    

  </body>
</html>

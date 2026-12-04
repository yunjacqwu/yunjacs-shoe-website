<?php
  session_start();

  // Periksa apakah pengguna sudah login
  if(!isset($_SESSION['login'])) {
      header('location: ../login.php'); // Redirect ke halaman login jika belum login
      exit;
  }

  if (!isset($_SESSION['user_id'])) {
    echo "User ID is not set in the session";
    exit;
  }
  include('../config.php');
  $user_id = $_SESSION['user_id'];

  // Fetch cart items for the logged-in user
  $queryCart = mysqli_stmt_get_result(db_exec($con, "SELECT * FROM cart WHERE user_id = ?", 'i', [(int)$user_id]));
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>yunjac's | Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <link rel="stylesheet" href="ustyle-page.css?v=<?= filemtime(__DIR__ . '/ustyle-page.css') ?>" />
    <link rel="stylesheet" href="dropdowncat.css" />
  </head>

  <body>
    <?php $navActive = 'cart'; include __DIR__ . '/includes/header.php'; ?>

    <section id="page-header" class="about-header">
      <h2>#Cart</h2>

      <p>Effortless Checkout. Shop with Confidence!</p>
    </section>
    <!-- Keranjang/Cart -->
    <section id="cart" class="section-p1">
        <table width="100%">
            <thead>
                <tr>
                    <td>Remove</td>
                    <td>Image</td>
                    <td>Product</td>
                    <td>Price</td>
                    <td>Quantity</td>
                    <td>Subtotal</td>
                </tr>
            </thead>
            <tbody id="cart-items">
                <?php
                $total = 0;
                if (mysqli_num_rows($queryCart) > 0) {
                    while ($cartItem = mysqli_fetch_assoc($queryCart)) {
                        $total += $cartItem['subtotal'];
                        echo '<tr>';
                        echo '<td><a href="#" onclick="removeProduct(' . $cartItem['id'] . ')"><i class="fa-solid fa-circle-xmark"></i></a></td>';
                        echo '<td><img src="../adminpanel/uploads/product/' . htmlspecialchars($cartItem['image']) . '" alt="" /></td>';
                        echo '<td>' . htmlspecialchars($cartItem['product_name']) . ' (' . htmlspecialchars($cartItem['product_size']) . ')</td>';
                        echo '<td>Rp' . number_format($cartItem['price'], 0, ',', '.') . '</td>';
                        echo '<td><input type="number" value="' . htmlspecialchars($cartItem['quantity']) . '" min="1" onchange="updateQuantity(' . $cartItem['id'] . ', this.value)" /></td>';
                        echo '<td>Rp' . number_format($cartItem['subtotal'], 0, ',', '.') . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="6" style="text-align: center; font-weight: bold;">Anda belum memasukkan produk ke dalam keranjang.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </section>


    <!-- Appy Coupon/Kode Discount -->
    <section id="cart-add" class="section-p1">
      <div id="coupon">
        <h3>Apply Coupon</h3>
        <div>
          <input type="text" placeholder="Enter Your Coupon" />
          <button class="submit">Apply</button>
        </div>
      </div>
      <!-- Jumlah Keseluruhan dari Keranjang/Cart yang ada di atas -->
      <div id="subtotal">
          <h3>Cart Totals</h3>
          <table>
              <tr>
                  <td>Cart Subtotal</td>
                  <td>Rp<?php echo number_format($total, 0, ',', '.'); ?></td>
              </tr>
              <tr>
                  <td>Shipping</td>
                  <td>Free</td>
              </tr>
              <tr>
                  <td><strong>Total</strong></td>
                  <td><strong>Rp<?php echo number_format($total, 0, ',', '.'); ?></strong></td>
              </tr>
          </table>
          <button class="submit" onclick="proceedToCheckout()">Proceed to checkout</button>
      </div>
    </section>
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <?php include __DIR__ . '/includes/scripts.php'; ?>
    <script>
    function removeProduct(cartId) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "remove_from_cart.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                location.reload();
            }
        };
        xhr.send("cart_id=" + cartId);
    }

    function updateQuantity(cartId, quantity) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "update_cart_quantity.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                location.reload();
            }
        };
        xhr.send("cart_id=" + cartId + "&quantity=" + quantity);
    }
    </script>
    <script>
      function proceedToCheckout() {
        window.location.href = "checkout.php";
    }
    </script>
  </body>
</html>

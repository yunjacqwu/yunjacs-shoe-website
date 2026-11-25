<?php
    require 'includes/auth.php';
    include('../config.php');
    include('includes/header.php');
    include('includes/topbar.php');
    include('includes/sidebar.php');

    $orders = mysqli_query($con, "SELECT o.id, o.created_at, o.name, o.phone, o.email, o.address, o.quantity, o.subtotal, p.name AS product_name FROM orders o LEFT JOIN products p ON p.id = o.product_id ORDER BY o.created_at DESC, o.id DESC");
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content-header">
      <h1>
        Orders <small>All customer orders</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Orders</li>
      </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Order List</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Date</th>
                                    <th>Customer</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($orders as $o) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($o['id']) ?></td>
                                    <td><?= htmlspecialchars($o['created_at']) ?></td>
                                    <td><?= htmlspecialchars($o['name']) ?></td>
                                    <td><?= htmlspecialchars($o['phone']) ?></td>
                                    <td><?= htmlspecialchars($o['email']) ?></td>
                                    <td><?= htmlspecialchars($o['address']) ?></td>
                                    <td><?= htmlspecialchars($o['product_name'] ?? '(deleted product)') ?></td>
                                    <td><?= htmlspecialchars($o['quantity']) ?></td>
                                    <td>Rp<?= number_format($o['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include('includes/script.php'); ?>
<?php include('includes/footer.php'); ?>

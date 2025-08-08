<?php
require '../db.php';
session_start();
if (empty($_SESSION['admin_logged'])) { header('Location: login.php'); exit; }
include '../inc/header.php';

$total_p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM products"))['c'];
$total_o = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders"))['c'];
?>
<h1>Admin Dashboard</h1>
<div class="row">
  <div class="col-md-4">
    <div class="card p-3">
      <h5>Total Products</h5>
      <h2><?php echo $total_p; ?></h2>
      <a href="products.php" class="btn btn-sm btn-outline-primary">Manage Products</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <h5>Total Orders</h5>
      <h2><?php echo $total_o; ?></h2>
      <a href="orders.php" class="btn btn-sm btn-outline-primary">Manage Orders</a>
    </div>
  </div>
</div>
<?php include '../inc/footer.php'; ?>
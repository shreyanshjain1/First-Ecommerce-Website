<?php
require 'db.php';
session_start();
include 'inc/header.php';
if (!isset($_GET['id'])) { echo '<div class="alert alert-danger">Order ID missing</div>'; include 'inc/footer.php'; exit; }
$id = intval($_GET['id']);
$r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id = $id"));
?>
<div class="text-center">
  <h1>Thank you!</h1>
  <p>Your order <strong>#<?php echo $r['id']; ?></strong> was placed successfully.</p>
  <a href="index.php" class="btn btn-primary">Continue shopping</a>
</div>
<?php include 'inc/footer.php'; ?>
<?php
require 'db.php';
session_start();
include 'inc/header.php';

if (!isset($_GET['id'])) { header("Location: products.php"); exit; }
$id = intval($_GET['id']);
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($res);
if (!$product) { echo '<div class="alert alert-danger">Product not found</div>'; include 'inc/footer.php'; exit; }
?>
<div class="row">
  <div class="col-md-6">
    <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid" alt="">
  </div>
  <div class="col-md-6">
    <h2><?php echo htmlspecialchars($product['name']); ?></h2>
    <p class="h4">₱ <?php echo number_format($product['price'],2); ?></p>
    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
    <form action="cart_action.php?action=add" method="get" class="d-flex align-items-center">
      <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
      <input type="number" name="qty" value="1" min="1" class="form-control me-2" style="width:100px;">
      <button class="btn btn-primary">Add to Cart</button>
    </form>
  </div>
</div>

<?php include 'inc/footer.php'; ?>
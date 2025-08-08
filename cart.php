<?php
require 'db.php';
session_start();
include 'inc/header.php';

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cart)) {
    echo '<div class="alert alert-info">Your cart is empty. <a href="products.php">Shop now</a></div>';
    include 'inc/footer.php';
    exit;
}
$ids = implode(',', array_map('intval', array_keys($cart)));
$sql = "SELECT * FROM products WHERE id IN ($ids)";
$res = mysqli_query($conn, $sql);
$products = [];
while ($r = mysqli_fetch_assoc($res)) $products[$r['id']] = $r;
$total = 0;
?>

<h1>Shopping Cart</h1>
<form method="post" action="cart_action.php?action=update">
<table class="table">
  <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($cart as $pid => $qty):
      $p = $products[$pid];
      $subtotal = $p['price'] * $qty;
      $total += $subtotal;
  ?>
    <tr>
      <td><?php echo htmlspecialchars($p['name']); ?></td>
      <td>₱ <?php echo number_format($p['price'],2); ?></td>
      <td><input type="number" name="quant[<?php echo $pid; ?>]" value="<?php echo $qty; ?>" min="0" class="form-control" style="width:100px;"></td>
      <td>₱ <?php echo number_format($subtotal,2); ?></td>
      <td><a href="cart_action.php?action=remove&id=<?php echo $pid; ?>" class="btn btn-sm btn-danger">Remove</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<div class="d-flex justify-content-between align-items-center">
  <div><a href="products.php" class="btn btn-link">Continue shopping</a></div>
  <div>
    <strong class="me-3">Total: ₱ <?php echo number_format($total,2); ?></strong>
    <a href="checkout.php" class="btn btn-success">Checkout</a>
    <button type="submit" class="btn btn-primary">Update Cart</button>
  </div>
</div>
</form>

<?php include 'inc/footer.php'; ?>
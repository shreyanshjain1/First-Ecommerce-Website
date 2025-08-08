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
$total = 0;
while ($r = mysqli_fetch_assoc($res)) {
    $products[$r['id']] = $r;
    $total += $r['price'] * $cart[$r['id']];
}
?>
<h1>Checkout</h1>
<form method="post" action="place_order.php">
  <div class="mb-3">
    <label class="form-label">Full name</label>
    <input type="text" name="customer_name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Phone</label>
    <input type="text" name="phone" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Address</label>
    <textarea name="address" class="form-control" rows="3" required></textarea>
  </div>

  <h4>Order Summary</h4>
  <ul class="list-group mb-3">
    <?php foreach ($cart as $pid => $qty): 
        $p = $products[$pid];
        $subtotal = $p['price'] * $qty;
    ?>
      <li class="list-group-item d-flex justify-content-between">
        <div><?php echo htmlspecialchars($p['name']); ?> × <?php echo $qty; ?></div>
        <div>₱ <?php echo number_format($subtotal,2); ?></div>
      </li>
    <?php endforeach; ?>
    <li class="list-group-item d-flex justify-content-between">
      <strong>Total</strong>
      <strong>₱ <?php echo number_format($total,2); ?></strong>
    </li>
  </ul>

  <button class="btn btn-success" type="submit">Place Order</button>
</form>

<?php include 'inc/footer.php'; ?>
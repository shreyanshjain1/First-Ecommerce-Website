<?php
require '../db.php';
session_start();
if (empty($_SESSION['admin_logged'])) { header('Location: login.php'); exit; }
if (!isset($_GET['id'])) { header('Location: orders.php'); exit; }
$id = intval($_GET['id']);
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id = $id"));
$items_res = mysqli_query($conn, "SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = $id");
include '../inc/header.php';
?>
<h1>Order #<?php echo $order['id']; ?></h1>
<p><strong>Customer:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
<p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
<p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($order['address'])); ?></p>
<p><strong>Status:</strong> <?php echo $order['status']; ?></p>

<h4>Items</h4>
<table class="table">
  <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
  <tbody>
    <?php $total = 0; while ($it = mysqli_fetch_assoc($items_res)):
      $sub = $it['price'] * $it['quantity']; $total += $sub; ?>
      <tr>
        <td><?php echo htmlspecialchars($it['name']); ?></td>
        <td><?php echo $it['quantity']; ?></td>
        <td>₱ <?php echo number_format($it['price'],2); ?></td>
        <td>₱ <?php echo number_format($sub,2); ?></td>
      </tr>
    <?php endwhile; ?>
    <tr><td colspan="3"><strong>Total</strong></td><td><strong>₱ <?php echo number_format($total,2); ?></strong></td></tr>
  </tbody>
</table>

<form method="post" action="update_status.php" class="row g-3">
  <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
  <div class="col-auto">
    <select name="status" class="form-select">
      <option <?php if ($order['status']=='Pending') echo 'selected'; ?>>Pending</option>
      <option <?php if ($order['status']=='Shipped') echo 'selected'; ?>>Shipped</option>
      <option <?php if ($order['status']=='Delivered') echo 'selected'; ?>>Delivered</option>
    </select>
  </div>
  <div class="col-auto"><button class="btn btn-primary">Update Status</button></div>
</form>

<?php include '../inc/footer.php'; ?>
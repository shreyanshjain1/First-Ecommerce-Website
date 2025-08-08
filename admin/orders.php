<?php
require '../db.php';
session_start();
if (empty($_SESSION['admin_logged'])) { header('Location: login.php'); exit; }
include '../inc/header.php';

$res = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1>Orders</h1>
  <a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Customer</th><th>Email</th><th>Status</th><th>Created</th><th>Actions</th></tr></thead>
  <tbody>
    <?php while ($r = mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo htmlspecialchars($r['customer_name']); ?></td>
        <td><?php echo htmlspecialchars($r['email']); ?></td>
        <td><?php echo $r['status']; ?></td>
        <td><?php echo $r['created_at']; ?></td>
        <td><a href="order_view.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-primary">View</a></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php include '../inc/footer.php'; ?>
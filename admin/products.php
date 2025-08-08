<?php
require '../db.php';
session_start();
if (empty($_SESSION['admin_logged'])) { header('Location: login.php'); exit; }
include '../inc/header.php';

$res = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1>Products</h1>
  <a href="product_add.php" class="btn btn-success">Add Product</a>
</div>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Image</th><th>Actions</th></tr></thead>
  <tbody>
    <?php while ($r = mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo htmlspecialchars($r['name']); ?></td>
        <td>₱ <?php echo number_format($r['price'],2); ?></td>
        <td><img src="../uploads/<?php echo htmlspecialchars($r['image']); ?>" style="height:50px;"></td>
        <td>
          <a href="product_edit.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
          <a href="product_delete.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php include '../inc/footer.php'; ?>
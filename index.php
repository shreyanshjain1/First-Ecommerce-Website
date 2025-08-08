<?php
require 'db.php';
session_start();
include 'inc/header.php';

$sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT 4";
$res = mysqli_query($conn, $sql);
?>
<div class="row mb-4">
  <div class="col-12">
    <h1 class="mb-3">Featured Products</h1>
  </div>
  <?php while ($row = mysqli_fetch_assoc($res)): ?>
    <div class="col-md-3 mb-3">
      <div class="card h-100">
        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
          <p class="card-text text-truncate"><?php echo htmlspecialchars($row['description']); ?></p>
          <div class="mt-auto">
            <p class="h6">₱ <?php echo number_format($row['price'],2); ?></p>
            <a href="product.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">View</a>
            <a href="cart_action.php?action=add&id=<?php echo $row['id']; ?>&qty=1" class="btn btn-outline-primary btn-sm">Add</a>
          </div>
        </div>
      </div>
    </div>
  <?php endwhile; ?>
</div>

<div class="row">
  <div class="col-12">
    <a href="products.php" class="btn btn-link">See all products →</a>
  </div>
</div>

<?php include 'inc/footer.php'; ?>
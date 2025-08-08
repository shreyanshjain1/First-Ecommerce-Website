<?php
require 'db.php';
session_start();
include 'inc/header.php';

$per_page = 9;
$page = isset($_GET['page']) ? max(1,intval($_GET['page'])) : 1;
$offset = ($page - 1) * $per_page;

$total_r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM products"));
$total = $total_r['cnt'];
$total_pages = ceil($total / $per_page);

$sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT $offset, $per_page";
$res = mysqli_query($conn, $sql);
?>

<h1 class="mb-4">Products</h1>
<div class="row">
  <?php while ($row = mysqli_fetch_assoc($res)): ?>
    <div class="col-md-4 mb-3">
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

<nav>
  <ul class="pagination">
    <?php for ($p=1;$p<=$total_pages;$p++): ?>
      <li class="page-item <?php if ($p==$page) echo 'active'; ?>"><a class="page-link" href="products.php?page=<?php echo $p; ?>"><?php echo $p; ?></a></li>
    <?php endfor; ?>
  </ul>
</nav>

<?php include 'inc/footer.php'; ?>
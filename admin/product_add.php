<?php
require '../db.php';
session_start();
if (empty($_SESSION['admin_logged'])) { header('Location: login.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    if ($name === '') $err = 'Name required';
    if ($err === '') {
        $img = 'no-image.png';
        if (!empty($_FILES['image']['name'])) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg','jpeg','png','gif'];
            if (!in_array(strtolower($ext), $allowed)) {
                $err = 'Invalid image type';
            } else {
                $img = time().'_'.basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/'.$img);
            }
        }
        if ($err === '') {
            $stmt = mysqli_prepare($conn, "INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssds", $name, $desc, $price, $img);
            mysqli_stmt_execute($stmt);
            header('Location: products.php');
            exit;
        }
    }
}
include '../inc/header.php';
?>
<h1>Add Product</h1>
<?php if ($err): ?><div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
  <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
  <div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description"></textarea></div>
  <div class="mb-3"><label class="form-label">Price</label><input class="form-control" name="price" type="number" step="0.01" required></div>
  <div class="mb-3"><label class="form-label">Image</label><input class="form-control" name="image" type="file" accept="image/*"></div>
  <div><button class="btn btn-success">Add Product</button></div>
</form>
<?php include '../inc/footer.php'; ?>
<?php
require '../db.php';
session_start();
if (empty($_SESSION['admin_logged'])) { header('Location: login.php'); exit; }
if (!isset($_GET['id'])) { header('Location: products.php'); exit; }
$id = intval($_GET['id']);
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($res);
$err = '';
if (!$product) { echo 'Product not found'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    if ($name === '') $err = 'Name required';
    if ($err === '') {
        $img = $product['image'];
        if (!empty($_FILES['image']['name'])) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg','jpeg','png','gif'];
            if (!in_array(strtolower($ext), $allowed)) {
                $err = 'Invalid image type';
            } else {
                $img = time().'_'.basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/'.$img);
                // delete old image if not placeholder
                if ($product['image'] && $product['image'] !== 'no-image.png' && file_exists('../uploads/'.$product['image'])) {
                    @unlink('../uploads/'.$product['image']);
                }
            }
        }
        if ($err === '') {
            $stmt2 = mysqli_prepare($conn, "UPDATE products SET name=?, description=?, price=?, image=? WHERE id=?");
            mysqli_stmt_bind_param($stmt2, "ssdsi", $name, $desc, $price, $img, $id);
            mysqli_stmt_execute($stmt2);
            header('Location: products.php');
            exit;
        }
    }
}

include '../inc/header.php';
?>
<h1>Edit Product</h1>
<?php if ($err): ?><div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
  <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required></div>
  <div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description"><?php echo htmlspecialchars($product['description']); ?></textarea></div>
  <div class="mb-3"><label class="form-label">Price</label><input class="form-control" name="price" type="number" step="0.01" value="<?php echo $product['price']; ?>" required></div>
  <div class="mb-3"><label class="form-label">Image (leave empty to keep)</label><input class="form-control" name="image" type="file" accept="image/*"></div>
  <div class="mb-3"><img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" style="height:100px;"></div>
  <div><button class="btn btn-primary">Save Changes</button></div>
</form>
<?php include '../inc/footer.php'; ?>
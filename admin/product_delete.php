<?php
require '../db.php';
session_start();
if (empty($_SESSION['admin_logged'])) { header('Location: login.php'); exit; }
if (!isset($_GET['id'])) { header('Location: products.php'); exit; }
$id = intval($_GET['id']);
$r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM products WHERE id = $id"));
if ($r && $r['image'] && $r['image'] !== 'no-image.png' && file_exists('../uploads/'.$r['image'])) {
    @unlink('../uploads/'.$r['image']);
}
mysqli_query($conn, "DELETE FROM products WHERE id = $id");
header('Location: products.php');
exit;
?>
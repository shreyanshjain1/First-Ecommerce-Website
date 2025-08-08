<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit;
}
$customer_name = trim($_POST['customer_name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$address = trim($_POST['address']);
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

$errors = [];
if ($customer_name === '') $errors[] = 'Name is required';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
if ($phone === '') $errors[] = 'Phone is required';
if ($address === '') $errors[] = 'Address is required';
if (empty($cart)) $errors[] = 'Cart is empty';

if (!empty($errors)) {
    foreach ($errors as $e) echo '<div class="alert alert-danger">'.htmlspecialchars($e).'</div>';
    echo '<a href="checkout.php" class="btn btn-link">Go back</a>';
    exit;
}

// Insert order
$stmt = mysqli_prepare($conn, "INSERT INTO orders (customer_name, email, phone, address) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $customer_name, $email, $phone, $address);
if (!mysqli_stmt_execute($stmt)) {
    die('Database error');
}
$order_id = mysqli_insert_id($conn);

// Insert order items
$ids = implode(',', array_map('intval', array_keys($cart)));
$sql = "SELECT * FROM products WHERE id IN ($ids)";
$res = mysqli_query($conn, $sql);
$products = [];
while ($r = mysqli_fetch_assoc($res)) $products[$r['id']] = $r;

$stmt_item = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
foreach ($cart as $pid => $qty) {
    $price = $products[$pid]['price'];
    mysqli_stmt_bind_param($stmt_item, "iiid", $order_id, $pid, $qty, $price);
    mysqli_stmt_execute($stmt_item);
}

// Clear cart
unset($_SESSION['cart']);

header('Location: order_success.php?id='.$order_id);
exit;
?>
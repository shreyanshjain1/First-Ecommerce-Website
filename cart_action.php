<?php
require 'db.php';
session_start();

$action = isset($_GET['action']) ? $_GET['action'] : '';
if ($action == 'add') {
    $id = intval($_GET['id']);
    $qty = intval($_GET['qty']) ? intval($_GET['qty']) : 1;
    if ($id > 0) {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] += $qty;
        else $_SESSION['cart'][$id] = $qty;
    }
    header('Location: cart.php');
    exit;
} elseif ($action == 'update') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quant'])) {
        foreach ($_POST['quant'] as $pid => $q) {
            $pid = intval($pid);
            $q = intval($q);
            if ($q <= 0) {
                unset($_SESSION['cart'][$pid]);
            } else {
                $_SESSION['cart'][$pid] = $q;
            }
        }
    }
    header('Location: cart.php');
    exit;
} elseif ($action == 'remove') {
    $id = intval($_GET['id']);
    if (isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>
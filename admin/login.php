<?php
require '../db.php';
session_start();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    if ($username === '' || $password === '') $err = 'Enter username & password';
    else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM admin_users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($res);
        if ($row) {
            // For simplicity: supports plain-text password in db
            if ($row['password'] === $password) {
                $_SESSION['admin_logged'] = true;
                $_SESSION['admin_user'] = $row['username'];
                header('Location: dashboard.php');
                exit;
            } else {
                $err = 'Invalid credentials';
            }
        } else {
            $err = 'Invalid credentials';
        }
    }
}
?>
<!doctype html>
<html><head>
  <meta charset="utf-8">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <h3 class="mb-3">Admin Login</h3>
      <?php if ($err): ?><div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-3"><input class="form-control" name="username" placeholder="Username" required></div>
        <div class="mb-3"><input class="form-control" name="password" placeholder="Password" type="password" required></div>
        <div class="d-grid"><button class="btn btn-primary">Login</button></div>
      </form>
    </div>
  </div>
</div>
</body></html>
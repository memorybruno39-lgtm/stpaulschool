<?php
session_start();
require_once __DIR__ . '/../config.php';
if(isset($_POST['username']) && isset($_POST['password'])){
  if($_POST['username'] === $ADMIN_USERNAME && $_POST['password'] === $ADMIN_PASSWORD){
    $_SESSION['admin'] = $ADMIN_USERNAME;
    header('Location: dashboard.php'); exit;
  } else {
    $err = 'Invalid credentials';
  }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light"><div class="container py-5">
<div class="row justify-content-center"><div class="col-md-6">
<div class="card p-4">
  <h4>Admin Login</h4>
  <?php if(isset($err)) echo '<div class="alert alert-danger">'.htmlspecialchars($err).'</div>'; ?>
  <form method="post">
    <div class="mb-3"><input name="username" class="form-control" placeholder="Username" required></div>
    <div class="mb-3"><input name="password" type="password" class="form-control" placeholder="Password" required></div>
    <div class="d-flex justify-content-between">
      <button class="btn btn-success">Login</button>
      <a href="../index.php" class="btn btn-secondary">Public site</a>
    </div>
  </form>
</div></div></div></div></body></html>

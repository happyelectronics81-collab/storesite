<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (currentAdmin()) redirect(APP_URL . '/admin/index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ?');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        redirect(APP_URL . '/admin/index.php');
    }
    $error = 'Invalid credentials';
}
?>
<!DOCTYPE html>
<html lang="en" data-mdb-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | ohhyess</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.2/css/mdb.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow">
          <div class="card-body p-4">
            <h1 class="h4 text-center mb-4"><i class="fas fa-lock text-primary"></i> Admin Login</h1>
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <form method="post">
              <div class="form-outline mb-3">
                <input type="email" name="email" class="form-control" required value="admin@ohhyess.com">
                <label class="form-label">Email</label>
              </div>
              <div class="form-outline mb-4">
                <input type="password" name="password" class="form-control" required>
                <label class="form-label">Password</label>
              </div>
              <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <p class="small text-muted text-center mt-3">Default: admin@ohhyess.com / Admin@123</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.2/js/mdb.umd.min.js"></script>
</body>
</html>

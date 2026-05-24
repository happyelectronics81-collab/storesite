<?php
/**
 * One-time installer for ohhyess store
 */
$dbConfig = require __DIR__ . '/../config/database.php';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO(
            "mysql:host={$dbConfig['host']};charset=utf8mb4",
            $dbConfig['username'],
            $dbConfig['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // On free hosting, database already exists — use schema-hosting.sql
        $schemaFile = __DIR__ . '/../database/schema-hosting.sql';
        if (!file_exists($schemaFile)) {
            $schemaFile = __DIR__ . '/../database/schema.sql';
        }
        $sql = file_get_contents($schemaFile);
        // Skip CREATE DATABASE on shared hosting
        $sql = preg_replace('/CREATE DATABASE.*?;/is', '', $sql);
        $sql = preg_replace('/USE\s+\w+\s*;/i', '', $sql);

        $pdo = new PDO(
            "mysql:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset=utf8mb4",
            $dbConfig['username'],
            $dbConfig['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $pdo->exec($sql);

        // Set proper admin password: Admin@123
        $adminPass = password_hash('Admin@123', PASSWORD_DEFAULT);
        $pdo->prepare('UPDATE admins SET password = ? WHERE email = ?')->execute([$adminPass, 'admin@ohhyess.com']);

        // Sample products
        $count = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
        if ($count === 0) {
            $samples = [
                ['UI Kit Pro', 'ui-kit-pro', 'Modern MDBootstrap UI kit with 100+ components.', 49.99, 'templates', 120],
                ['WordPress Plugin Pack', 'wp-plugin-pack', 'Essential plugins bundle for developers.', 29.99, 'plugins', 85],
                ['Icon Bundle SVG', 'icon-bundle-svg', '5000+ premium SVG icons for web & mobile.', 19.99, 'graphics', 200],
                ['PHP Masterclass', 'php-masterclass', 'Complete PHP course with projects.', 79.99, 'courses', 95],
            ];
            foreach ($samples as $s) {
                $cat = $pdo->prepare('SELECT id FROM categories WHERE slug = ?');
                $cat->execute([$s[4]]);
                $catId = $cat->fetchColumn();
                $pdo->prepare('INSERT INTO products (category_id, title, slug, description, price, status, popularity) VALUES (?,?,?,?,?,?,?)')
                    ->execute([$catId, $s[0], $s[1], $s[2], $s[3], 'active', $s[5]]);
            }
            $pdo->exec("INSERT INTO coupons (code, type, value, min_order, usage_limit, expires_at) VALUES ('WELCOME10', 'percentage', 10, 0, 100, DATE_ADD(NOW(), INTERVAL 1 YEAR))");
        }

        $message = 'Installation complete! <a href="../index.php">Go to website</a> | <a href="../admin/login.php">Admin login</a> (admin@ohhyess.com / Admin@123)';
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Install ohhyess</title>
  <link href="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.2/css/mdb.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-body p-4 text-center">
            <h1 class="h3 mb-3"><i class="fas fa-bolt text-primary"></i> ohhyess Installer</h1>
            <p class="text-muted">Creates database, tables, admin account & sample products.</p>
            <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php else: ?>
            <form method="post">
              <button type="submit" class="btn btn-primary btn-lg">Run Installation</button>
            </form>
            <p class="small text-muted mt-3">Ensure MySQL is running in XAMPP and config/database.php is correct.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

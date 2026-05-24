<?php
$cfg = require __DIR__ . '/../config/database.php';
$pdo = new PDO("mysql:host={$cfg['host']};charset=utf8mb4", $cfg['username'], $cfg['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec(file_get_contents(__DIR__ . '/../database/schema.sql'));
$pdo2 = new PDO("mysql:host={$cfg['host']};dbname={$cfg['dbname']};charset=utf8mb4", $cfg['username'], $cfg['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$hash = password_hash('Admin@123', PASSWORD_DEFAULT);
$pdo2->prepare('UPDATE admins SET password = ? WHERE email = ?')->execute([$hash, 'admin@ohhyess.com']);
$count = (int)$pdo2->query('SELECT COUNT(*) FROM products')->fetchColumn();
if ($count === 0) {
    $samples = [
        ['UI Kit Pro', 'ui-kit-pro', 'Modern MDBootstrap UI kit with 100+ components.', 49.99, 'templates', 120],
        ['WordPress Plugin Pack', 'wp-plugin-pack', 'Essential plugins bundle.', 29.99, 'plugins', 85],
        ['Icon Bundle SVG', 'icon-bundle-svg', '5000+ premium SVG icons.', 19.99, 'graphics', 200],
        ['PHP Masterclass', 'php-masterclass', 'Complete PHP course.', 79.99, 'courses', 95],
    ];
    foreach ($samples as $s) {
        $cat = $pdo2->prepare('SELECT id FROM categories WHERE slug = ?');
        $cat->execute([$s[4]]);
        $pdo2->prepare('INSERT INTO products (category_id, title, slug, description, price, status, popularity) VALUES (?,?,?,?,?,?,?)')
            ->execute([$cat->fetchColumn(), $s[0], $s[1], $s[2], $s[3], 'active', $s[5]]);
    }
    $pdo2->exec("INSERT INTO coupons (code, type, value, min_order, usage_limit, expires_at) VALUES ('WELCOME10', 'percentage', 10, 0, 100, DATE_ADD(NOW(), INTERVAL 1 YEAR))");
}
echo "Installation OK. Products: " . $pdo2->query('SELECT COUNT(*) FROM products')->fetchColumn() . PHP_EOL;

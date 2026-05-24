<?php
/**
 * Upload with site, open in browser once, then DELETE.
 * https://yoursite.com/hosting-check.php
 */
header('Content-Type: text/plain; charset=utf-8');
echo "ohhyess hosting check\n";
echo "PHP: " . PHP_VERSION . "\n";
echo "PDO MySQL: " . (extension_loaded('pdo_mysql') ? 'OK' : 'MISSING') . "\n";
echo "uploads writable: " . (is_writable(__DIR__ . '/uploads') ? 'OK' : 'NOT WRITABLE - chmod 755') . "\n";

$cfgFile = __DIR__ . '/config/database.php';
if (!file_exists($cfgFile)) {
    echo "config/database.php: MISSING - copy from database.example.php\n";
    exit;
}
$cfg = require $cfgFile;
try {
    $pdo = new PDO(
        "mysql:host={$cfg['host']};dbname={$cfg['dbname']};charset=utf8mb4",
        $cfg['username'],
        $cfg['password']
    );
    echo "MySQL: OK\n";
    echo "Products: " . $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() . "\n";
} catch (Exception $e) {
    echo "MySQL: FAIL - " . $e->getMessage() . "\n";
}

$app = @include __DIR__ . '/config/app.php';
echo "app.url: " . ($app['url'] ?? '(auto)') . "\n";
echo "\nDelete hosting-check.php when done.\n";

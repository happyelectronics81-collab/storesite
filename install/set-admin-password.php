<?php
/**
 * Run ONCE on hosting after importing schema-hosting.sql
 * Sets admin password to Admin@123 then DELETE this file.
 */
require_once __DIR__ . '/../config/database.php';

header('Content-Type: text/html; charset=utf-8');

try {
    $cfg = require __DIR__ . '/../config/database.php';
    $pdo = new PDO(
        "mysql:host={$cfg['host']};dbname={$cfg['dbname']};charset=utf8mb4",
        $cfg['username'],
        $cfg['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $hash = password_hash('Admin@123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE admins SET password = ? WHERE email = ?');
    $stmt->execute([$hash, 'admin@ohhyess.com']);
    if ($stmt->rowCount() === 0) {
        $pdo->prepare('INSERT INTO admins (name, email, password, role) VALUES (?,?,?,?)')
            ->execute(['Super Admin', 'admin@ohhyess.com', $hash, 'super_admin']);
    }
    echo '<h1>Admin password set</h1>';
    echo '<p>Login: <strong>admin@ohhyess.com</strong> / <strong>Admin@123</strong></p>';
    echo '<p style="color:red"><strong>Delete install/set-admin-password.php now!</strong></p>';
} catch (Exception $e) {
    echo '<h1>Error</h1><p>' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<p>Fix config/database.php first.</p>';
}
